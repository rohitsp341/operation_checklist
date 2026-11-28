<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');
        $userRole = Session::get('role');
        $outletId = Session::get('outlet_id');
        $statusFilter = $request->query('status', 'all');

        $query = DB::table('checklist_instances')
            ->leftJoin('outlets', 'checklist_instances.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as reviewer', 'checklist_instances.reviewer_id', '=', 'reviewer.id')
            ->where('checklist_instances.client_id', $clientId);

        if ($userRole === 'staff') {
            $query->where(function ($q) use ($userId, $outletId) {
                $q->where('checklist_instances.assignee_id', $userId);
                if ($outletId) {
                    $q->orWhere('checklist_instances.outlet_id', $outletId);
                }
            });
        }

        if ($statusFilter !== 'all') {
            if ($statusFilter === 'due') {
                $query->whereIn('checklist_instances.status', ['due', 'in_progress']);
            } elseif ($statusFilter === 'rework') {
                $query->where('checklist_instances.status', 'rework_required');
            } elseif ($statusFilter === 'submitted') {
                $query->whereIn('checklist_instances.status', ['pending_review', 'resubmitted']);
            } elseif ($statusFilter === 'closed') {
                $query->where('checklist_instances.status', 'closed');
            } else {
                $query->where('checklist_instances.status', $statusFilter);
            }
        }

        $instances = $query->select(
            'checklist_instances.*',
            'outlets.name as outlet_name',
            'reviewer.name as reviewer_name'
        )->orderBy('checklist_instances.due_at', 'desc')->get();

        // Calculate card counts for staff summary
        $counts = [
            'due_today' => DB::table('checklist_instances')->where('client_id', $clientId)->whereIn('status', ['due', 'in_progress'])->count(),
            'rework' => DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'rework_required')->count(),
            'submitted' => DB::table('checklist_instances')->where('client_id', $clientId)->whereIn('status', ['pending_review', 'resubmitted'])->count(),
            'closed' => DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'closed')->count(),
        ];

        $currentOutlet = DB::table('outlets')->where('id', $outletId ?: 1)->first();

        return view('staff.index', compact('instances', 'counts', 'statusFilter', 'currentOutlet'));
    }

    public function execute(Request $request, $instanceId)
    {
        $clientId = Session::get('client_id', 1);

        $instance = DB::table('checklist_instances')
            ->leftJoin('outlets', 'checklist_instances.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as reviewer', 'checklist_instances.reviewer_id', '=', 'reviewer.id')
            ->where('checklist_instances.id', $instanceId)
            ->where('checklist_instances.client_id', $clientId)
            ->select('checklist_instances.*', 'outlets.name as outlet_name', 'reviewer.name as reviewer_name')
            ->first();

        if (!$instance) {
            return redirect()->route('staff.checklists')->with('error', 'Checklist instance not found.');
        }

        // Get points
        $points = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $instance->template_id)
            ->where('status', 'active')
            ->orderBy('sequence', 'asc')
            ->get();

        // Existing responses for current revision
        $existingResponses = DB::table('point_responses')
            ->where('client_id', $clientId)
            ->where('instance_id', $instanceId)
            ->where('revision_no', $instance->current_revision)
            ->get()
            ->keyBy('point_id');

        // Existing evidence files
        $existingEvidence = DB::table('evidence_files')
            ->where('client_id', $clientId)
            ->where('instance_id', $instanceId)
            ->where('revision_no', $instance->current_revision)
            ->get()
            ->keyBy('point_id');

        // Existing defects if in rework
        $defects = DB::table('defects')
            ->where('client_id', $clientId)
            ->where('instance_id', $instanceId)
            ->where('status', '!=', 'resolved')
            ->get()
            ->keyBy('point_id');

        // Mark in_progress if due
        if ($instance->status === 'due') {
            DB::table('checklist_instances')->where('id', $instanceId)->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'updated_at' => now(),
            ]);
            $instance->status = 'in_progress';
        }

        return view('staff.execute', compact('instance', 'points', 'existingResponses', 'existingEvidence', 'defects'));
    }

    public function saveDraft(Request $request, $instanceId)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');

        $instance = DB::table('checklist_instances')->where('id', $instanceId)->where('client_id', $clientId)->first();
        if (!$instance) {
            return response()->json(['success' => false, 'message' => 'Instance not found.'], 404);
        }

        $responses = $request->input('responses', []);
        foreach ($responses as $pointId => $data) {
            $answer = isset($data['answer']) ? $data['answer'] : null;
            $textValue = isset($data['text_value']) ? $data['text_value'] : null;

            DB::table('point_responses')->updateOrInsert(
                [
                    'client_id' => $clientId,
                    'instance_id' => $instanceId,
                    'point_id' => $pointId,
                    'revision_no' => $instance->current_revision,
                ],
                [
                    'answer' => $answer,
                    'text_value' => $textValue,
                    'submitted_by' => $userId,
                    'submitted_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Draft saved successfully.']);
    }

    public function submit(Request $request, $instanceId)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');

        $instance = DB::table('checklist_instances')->where('id', $instanceId)->where('client_id', $clientId)->first();
        if (!$instance) {
            return redirect()->route('staff.checklists')->with('error', 'Instance not found.');
        }

        $points = DB::table('checklist_points')
            ->where('client_id', $clientId)
            ->where('template_id', $instance->template_id)
            ->where('status', 'active')
            ->get();

        $errors = [];
        $responses = $request->input('responses', []);

        // Ensure upload directory exists in storage/app/public/evidence
        $clientEvidenceDir = storage_path('app/public/evidence/' . $clientId . '/' . $instanceId);
        if (!file_exists($clientEvidenceDir)) {
            mkdir($clientEvidenceDir, 0777, true);
        }

        // Process each point
        foreach ($points as $point) {
            $pData = isset($responses[$point->id]) ? $responses[$point->id] : [];
            $answer = isset($pData['answer']) ? trim($pData['answer']) : null;
            $textValue = isset($pData['text_value']) ? trim($pData['text_value']) : null;

            // Check if photo is uploaded for this point
            $hasFile = $request->hasFile("photo_{$point->id}");
            $existingFile = DB::table('evidence_files')
                ->where('client_id', $clientId)
                ->where('instance_id', $instanceId)
                ->where('point_id', $point->id)
                ->where('revision_no', $instance->current_revision)
                ->first();

            // Validations
            if ($point->is_mandatory) {
                if ($point->response_type === 'yes_no' && empty($answer)) {
                    $errors[] = "Please select Yes or No for '{$point->title}'.";
                }
                if ($point->response_type === 'text' && empty($textValue)) {
                    $errors[] = "Please enter reading/value for '{$point->title}'.";
                }
                if ($point->response_type === 'camera' && !$hasFile && !$existingFile) {
                    $errors[] = "Photo evidence is required for '{$point->title}'.";
                }
                if ($point->response_type === 'camera_text') {
                    if (!$hasFile && !$existingFile) {
                        $errors[] = "Photo evidence is required for '{$point->title}'.";
                    }
                    if (empty($textValue)) {
                        $errors[] = "Remarks are required for '{$point->title}'.";
                    }
                }
            }

            // Save response
            $respId = DB::table('point_responses')->updateOrInsert(
                [
                    'client_id' => $clientId,
                    'instance_id' => $instanceId,
                    'point_id' => $point->id,
                    'revision_no' => $instance->current_revision,
                ],
                [
                    'answer' => $answer ?: ($point->response_type === 'camera' ? 'yes' : null),
                    'text_value' => $textValue,
                    'submitted_by' => $userId,
                    'submitted_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Handle file upload to storage/app/public/evidence
            if ($hasFile) {
                $file = $request->file("photo_{$point->id}");
                $fileName = time() . '_' . $point->id . '_' . preg_replace('/[^a-zA-Z0-9_\.]/', '', $file->getClientOriginalName());
                $file->move($clientEvidenceDir, $fileName);
                $filePath = '/storage/evidence/' . $clientId . '/' . $instanceId . '/' . $fileName;

                DB::table('evidence_files')->updateOrInsert(
                    [
                        'client_id' => $clientId,
                        'instance_id' => $instanceId,
                        'point_id' => $point->id,
                        'revision_no' => $instance->current_revision,
                    ],
                    [
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => filesize($clientEvidenceDir . '/' . $fileName),
                        'captured_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        if (!empty($errors)) {
            return back()->withInput()->with('validation_errors', $errors);
        }

        // Determine new status
        $newStatus = ($instance->status === 'rework_required') ? 'resubmitted' : 'pending_review';

        DB::table('checklist_instances')->where('id', $instanceId)->update([
            'status' => $newStatus,
            'submitted_at' => now(),
            'updated_at' => now(),
        ]);

        // Send alert to reviewer
        $reviewerId = $instance->reviewer_id ?: 3; // Vikram Sharma
        $submitterName = Session::get('user_name', 'Staff');

        DB::table('notifications')->insert([
            'client_id' => $clientId,
            'instance_id' => $instanceId,
            'event_type' => ($newStatus === 'resubmitted') ? 'rework_resubmitted' : 'submission_received',
            'recipient_id' => $reviewerId,
            'title' => ($newStatus === 'resubmitted') ? 'Checklist Rework Resubmitted' : 'Checklist Submitted for Review',
            'message' => $submitterName . ' has submitted operations checklist for review.',
            'channel' => 'in_app',
            'is_read' => 0,
            'delivery_status' => 'sent',
            'sent_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Audit log
        DB::table('audit_logs')->insert([
            'client_id' => $clientId,
            'entity_type' => 'checklist_instance',
            'entity_id' => $instanceId,
            'action' => 'submit',
            'old_values' => json_encode(['status' => $instance->status]),
            'new_values' => json_encode(['status' => $newStatus, 'submitted_by' => $userId]),
            'actor_id' => $userId,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('staff.checklists')->with('success', 'Checklist submitted successfully! Awaiting supervisor review.');
    }
}
