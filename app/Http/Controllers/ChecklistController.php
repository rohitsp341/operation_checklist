<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $tab = $request->query('tab', 'items');

        $template = DB::table('checklist_templates')
            ->where('client_id', $clientId)
            ->where('status', '!=', 'archived')
            ->first();

        if (!$template) {
            $templateId = DB::table('checklist_templates')->insertGetId([
                'client_id' => $clientId,
                'name' => 'Operations Checklist',
                'description' => 'Operations checklist points and standards.',
                'location_scope' => 'all',
                'created_by' => Session::get('user_id'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $template = DB::table('checklist_templates')->where('id', $templateId)->first();
        }

        $points = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $template->id)
            ->orderBy('sequence', 'asc')
            ->get();

        $schedules = DB::table('checklist_schedules')
            ->leftJoin('outlets', 'checklist_schedules.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as assigned', 'checklist_schedules.assigned_user_id', '=', 'assigned.id')
            ->leftJoin('users as reviewers', 'checklist_schedules.reviewer_id', '=', 'reviewers.id')
            ->where('checklist_schedules.client_id', $clientId)
            ->select('checklist_schedules.*', 'outlets.name as outlet_name', 'assigned.name as assignee_name', 'reviewers.name as reviewer_name')
            ->get();

        $notifications = DB::table('notification_settings')
            ->where('client_id', $clientId)
            ->get();

        $outlets = DB::table('outlets')->where('client_id', $clientId)->where('status', 'active')->get();
        $staffUsers = DB::table('users')->where('client_id', $clientId)->where('role', 'staff')->get();
        $reviewers = DB::table('users')->where('client_id', $clientId)->whereIn('role', ['supervisor', 'auditor', 'admin'])->get();

        return view('admin.checklist', compact('template', 'points', 'schedules', 'notifications', 'outlets', 'staffUsers', 'reviewers', 'tab'));
    }

    public function storePoint(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $request->validate([
            'title' => 'required|string|max:255',
            'response_type' => 'required|in:yes_no,camera,text,camera_text',
        ]);

        $templateId = $request->input('template_id');
        if (!$templateId) {
            $tpl = DB::table('checklist_templates')->where('client_id', $clientId)->first();
            $templateId = $tpl ? $tpl->id : 1;
        }

        $nextSeq = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $templateId)
            ->max('sequence') + 1;

        $pointId = DB::table('checklist_points')->insertGetId([
            'client_id' => $clientId,
            'template_id' => $templateId,
            'title' => trim($request->input('title')),
            'instruction' => trim($request->input('instruction')),
            'sequence' => $nextSeq,
            'response_type' => $request->input('response_type'),
            'is_mandatory' => $request->has('is_mandatory') ? 1 : 1,
            'photo_rule' => $request->input('response_type') === 'camera' || $request->input('response_type') === 'camera_text' ? 'mandatory' : 'on_no_mandatory',
            'text_rule' => $request->input('response_type') === 'text' || $request->input('response_type') === 'camera_text' ? 'mandatory' : 'optional',
            'unit' => $request->input('unit'),
            'defect_severity' => $request->input('defect_severity', 'medium'),
            'status' => $request->input('status', 'active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'client_id' => $clientId,
            'entity_type' => 'checklist_point',
            'entity_id' => $pointId,
            'action' => 'create',
            'old_values' => null,
            'new_values' => json_encode($request->all()),
            'actor_id' => Session::get('user_id'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('checklists.index', ['tab' => 'items'])->with('success', 'Checklist point added successfully.');
    }

    public function updatePoint(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $point = DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->first();

        if (!$point) {
            return redirect()->route('checklists.index')->with('error', 'Checklist point not found.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'response_type' => 'required|in:yes_no,camera,text,camera_text',
        ]);

        DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->update([
            'title' => trim($request->input('title')),
            'instruction' => trim($request->input('instruction')),
            'response_type' => $request->input('response_type'),
            'unit' => $request->input('unit'),
            'defect_severity' => $request->input('defect_severity', 'medium'),
            'status' => $request->input('status', 'active'),
            'updated_at' => now(),
        ]);

        DB::table('audit_logs')->insert([
            'client_id' => $clientId,
            'entity_type' => 'checklist_point',
            'entity_id' => $id,
            'action' => 'update',
            'old_values' => json_encode($point),
            'new_values' => json_encode($request->all()),
            'actor_id' => Session::get('user_id'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('checklists.index', ['tab' => 'items'])->with('success', 'Checklist point updated.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $point = DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->first();

        if (!$point) {
            return response()->json(['success' => false, 'message' => 'Point not found.'], 404);
        }

        $newStatus = ($point->status === 'active') ? 'inactive' : 'active';
        DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->update([
            'status' => $newStatus,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => 'Status updated to ' . $newStatus,
        ]);
    }

    public function duplicatePoint(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $point = DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->first();

        if (!$point) {
            return redirect()->route('checklists.index')->with('error', 'Item not found.');
        }

        $nextSeq = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $point->template_id)
            ->max('sequence') + 1;

        DB::table('checklist_points')->insert([
            'client_id' => $clientId,
            'template_id' => $point->template_id,
            'title' => $point->title . ' (Copy)',
            'instruction' => $point->instruction,
            'sequence' => $nextSeq,
            'response_type' => $point->response_type,
            'is_mandatory' => $point->is_mandatory,
            'photo_rule' => $point->photo_rule,
            'text_rule' => $point->text_rule,
            'unit' => $point->unit,
            'defect_severity' => $point->defect_severity,
            'status' => $point->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('checklists.index', ['tab' => 'items'])->with('success', 'Checklist point duplicated.');
    }

    public function deletePoint(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        DB::table('checklist_points')->where('id', $id)->where('client_id', $clientId)->delete();

        return redirect()->route('checklists.index', ['tab' => 'items'])->with('success', 'Checklist point deleted.');
    }
}
