<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $schedules = DB::table('checklist_schedules')
            ->leftJoin('outlets', 'checklist_schedules.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as assigned', 'checklist_schedules.assigned_user_id', '=', 'assigned.id')
            ->leftJoin('users as reviewers', 'checklist_schedules.reviewer_id', '=', 'reviewers.id')
            ->where('checklist_schedules.client_id', $clientId)
            ->select(
                'checklist_schedules.*',
                'outlets.name as outlet_name',
                'assigned.name as assignee_name',
                'reviewers.name as reviewer_name'
            )
            ->get();

        $templates = DB::table('checklist_templates')->where('client_id', $clientId)->get();
        $outlets = DB::table('outlets')->where('client_id', $clientId)->get();
        $staffUsers = DB::table('users')->where('client_id', $clientId)->where('role', 'staff')->get();
        $reviewers = DB::table('users')->where('client_id', $clientId)->whereIn('role', ['supervisor', 'auditor'])->get();

        return view('schedules.index', compact('schedules', 'templates', 'outlets', 'staffUsers', 'reviewers'));
    }

    public function store(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $request->validate([
            'scheduled_time' => 'required',
            'recurrence_type' => 'required|in:daily,weekly,monthly,custom,one_time',
        ]);

        $templateId = $request->input('template_id');
        if (!$templateId) {
            $tpl = DB::table('checklist_templates')->where('client_id', $clientId)->first();
            $templateId = $tpl ? $tpl->id : 1;
        }

        $scheduleId = DB::table('checklist_schedules')->insertGetId([
            'client_id' => $clientId,
            'template_id' => $templateId,
            'title' => $request->input('title', 'Daily Operations Schedule'),
            'recurrence_type' => $request->input('recurrence_type', 'daily'),
            'days_of_week' => $request->input('days_of_week', 'mon,tue,wed,thu,fri,sat,sun'),
            'scheduled_time' => $request->input('scheduled_time', '09:00:00'),
            'due_time' => $request->input('due_time'),
            'due_offset_minutes' => $request->input('due_offset_minutes', 60),
            'grace_period_minutes' => $request->input('grace_period_minutes', 15),
            'reminder_before_minutes' => $request->input('reminder_before_minutes', 15),
            'overdue_notify_minutes' => $request->input('overdue_notify_minutes', 60),
            'escalation_minutes' => $request->input('escalation_minutes', 120),
            'outlet_id' => $request->input('outlet_id'),
            'assigned_role' => 'staff',
            'assigned_user_id' => $request->input('assigned_user_id'),
            'reviewer_id' => $request->input('reviewer_id'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Auto generate instance for today so staff can immediately see and execute it
        $outletId = $request->input('outlet_id') ?: 1;
        $assigneeId = $request->input('assigned_user_id') ?: 5;
        $reviewerId = $request->input('reviewer_id') ?: 3;

        $outlet = DB::table('outlets')->where('id', $outletId)->first();
        $outletName = $outlet ? $outlet->name : 'MG Road';

        $instanceId = DB::table('checklist_instances')->insertGetId([
            'client_id' => $clientId,
            'template_id' => $templateId,
            'schedule_id' => $scheduleId,
            'template_version' => 1,
            'title' => 'Operations Checklist - ' . $outletName,
            'outlet_id' => $outletId,
            'assignee_id' => $assigneeId,
            'reviewer_id' => $reviewerId,
            'scheduled_at' => now(),
            'due_at' => now()->addMinutes(90),
            'status' => 'due',
            'current_revision' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create notification for staff
        DB::table('notifications')->insert([
            'client_id' => $clientId,
            'instance_id' => $instanceId,
            'event_type' => 'task_assigned',
            'recipient_id' => $assigneeId,
            'title' => 'Operations Checklist Assigned',
            'message' => 'New operations checklist assigned for ' . $outletName . ' at ' . date('h:i A'),
            'channel' => 'in_app',
            'is_read' => 0,
            'delivery_status' => 'sent',
            'sent_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Schedule configured and checklist instance generated for execution!');
    }

    public function delete($id)
    {
        $clientId = Session::get('client_id', 1);
        DB::table('checklist_schedules')->where('id', $id)->where('client_id', $clientId)->delete();
        return redirect()->back()->with('success', 'Schedule deleted.');
    }
}
