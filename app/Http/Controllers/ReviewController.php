<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $tab = $request->query('tab', 'pending');

        $query = DB::table('checklist_instances')
            ->leftJoin('outlets', 'checklist_instances.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as submitter', 'checklist_instances.assignee_id', '=', 'submitter.id')
            ->leftJoin('users as reviewer', 'checklist_instances.reviewer_id', '=', 'reviewer.id')
            ->where('checklist_instances.client_id', $clientId);

        if ($tab === 'pending') {
            $query->whereIn('checklist_instances.status', ['pending_review', 'resubmitted']);
        } elseif ($tab === 'completed') {
            $query->where('checklist_instances.status', 'closed');
        } elseif ($tab === 'rework') {
            $query->where('checklist_instances.status', 'rework_required');
        }

        $instances = $query->select(
            'checklist_instances.*',
            'outlets.name as outlet_name',
            'submitter.name as submitter_name',
            'reviewer.name as reviewer_name'
        )->orderBy('checklist_instances.submitted_at', 'desc')->get();

        $counts = [
            'pending' => DB::table('checklist_instances')->where('client_id', $clientId)->whereIn('status', ['pending_review', 'resubmitted'])->count(),
            'completed' => DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'closed')->count(),
            'rework' => DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'rework_required')->count(),
        ];

        return view('review.index', compact('instances', 'counts', 'tab'));
    }

    public function show(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);

        $instance = DB::table('checklist_instances')
            ->leftJoin('outlets', 'checklist_instances.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as submitter', 'checklist_instances.assignee_id', '=', 'submitter.id')
            ->leftJoin('users as reviewer', 'checklist_instances.reviewer_id', '=', 'reviewer.id')
            ->where('checklist_instances.id', $id)
            ->where('checklist_instances.client_id', $clientId)
            ->select(
                'checklist_instances.*',
                'outlets.name as outlet_name',
                'submitter.name as submitter_name',
                'reviewer.name as reviewer_name'
            )
            ->first();

        if (!$instance) {
            return redirect()->route('reviews.index')->with('error', 'Submission not found.');
        }

        $points = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $instance->template_id)
            ->orderBy('sequence', 'asc')
            ->get();

        $responses = DB::table('point_responses')
            ->leftJoin('users', 'point_responses.submitted_by', '=', 'users.id')
            ->where('point_responses.client_id', $clientId)
            ->where('point_responses.instance_id', $id)
            ->where('point_responses.revision_no', $instance->current_revision)
            ->select('point_responses.*', 'users.name as submitter_name')
            ->get()
            ->keyBy('point_id');

        $evidence = DB::table('evidence_files')
            ->where('client_id', $clientId)
            ->where('instance_id', $id)
            ->where('revision_no', $instance->current_revision)
            ->get()
            ->keyBy('point_id');

        $reviewActions = DB::table('review_actions')
            ->leftJoin('users', 'review_actions.reviewer_id', '=', 'users.id')
            ->where('review_actions.client_id', $clientId)
            ->where('review_actions.instance_id', $id)
            ->select('review_actions.*', 'users.name as reviewer_name')
            ->orderBy('review_actions.action_at', 'desc')
            ->get();

        $defects = DB::table('defects')
            ->where('client_id', $clientId)
            ->where('instance_id', $id)
            ->get();

        return view('review.show', compact('instance', 'points', 'responses', 'evidence', 'reviewActions', 'defects'));
    }

    public function approve(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $reviewerId = Session::get('user_id');

        $instance = DB::table('checklist_instances')->where('id', $id)->where('client_id', $clientId)->first();
        if (!$instance) {
            return redirect()->route('reviews.index')->with('error', 'Instance not found.');
        }

        $comments = $request->input('comments', 'Verified and Approved');

        DB::table('checklist_instances')->where('id', $id)->update([
            'status' => 'closed',
            'reviewer_id' => $reviewerId,
            'reviewed_at' => now(),
            'closed_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('review_actions')->insert([
            'client_id' => $clientId,
            'instance_id' => $id,
            'revision_no' => $instance->current_revision,
            'reviewer_id' => $reviewerId,
            'action' => 'approved',
            'comments' => $comments,
            'action_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send notification to staff
        if ($instance->assignee_id) {
            DB::table('notifications')->insert([
                'client_id' => $clientId,
                'instance_id' => $id,
                'event_type' => 'task_closed',
                'recipient_id' => $instance->assignee_id,
                'title' => 'Checklist Approved & Closed',
                'message' => 'Your checklist "' . $instance->title . '" has been approved and closed.',
                'channel' => 'in_app',
                'is_read' => 0,
                'delivery_status' => 'sent',
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('reviews.index', ['tab' => 'completed'])->with('success', 'Checklist instance approved and closed.');
    }

    public function releaseRework(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $reviewerId = Session::get('user_id');

        $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        $instance = DB::table('checklist_instances')->where('id', $id)->where('client_id', $clientId)->first();
        if (!$instance) {
            return redirect()->route('reviews.index')->with('error', 'Instance not found.');
        }

        $reason = trim($request->input('reason'));
        $pointId = $request->input('failed_point_id', 1);

        DB::table('checklist_instances')->where('id', $id)->update([
            'status' => 'rework_required',
            'reviewer_id' => $reviewerId,
            'reviewed_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('review_actions')->insert([
            'client_id' => $clientId,
            'instance_id' => $id,
            'revision_no' => $instance->current_revision,
            'reviewer_id' => $reviewerId,
            'action' => 'rework_requested',
            'comments' => $reason,
            'action_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('defects')->insert([
            'client_id' => $clientId,
            'instance_id' => $id,
            'point_id' => $pointId,
            'revision_no' => $instance->current_revision,
            'finding' => $reason,
            'severity' => $request->input('severity', 'high'),
            'corrective_action' => $reason,
            'assigned_to' => $instance->assignee_id,
            'due_at' => now()->addHours(2),
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Send alert to staff matching Screen 6
        if ($request->has('notify_staff') || $request->input('notify_staff') == '1') {
            DB::table('notifications')->insert([
                'client_id' => $clientId,
                'instance_id' => $id,
                'event_type' => 'defect_released',
                'recipient_id' => $instance->assignee_id ?: 5,
                'title' => 'Checklist Rework Required',
                'message' => 'Your submission has been rejected. Remarks: ' . $reason . '. Please complete the task again.',
                'channel' => 'in_app',
                'is_read' => 0,
                'delivery_status' => 'sent',
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('reviews.index', ['tab' => 'rework'])->with('success', 'Defect recorded and released back to staff for rework.');
    }
}
