<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $totalScheduled = DB::table('checklist_instances')->where('client_id', $clientId)->count();
        $dueCount = DB::table('checklist_instances')->where('client_id', $clientId)->whereIn('status', ['due', 'in_progress'])->count();
        $pendingCount = DB::table('checklist_instances')->where('client_id', $clientId)->whereIn('status', ['pending_review', 'resubmitted'])->count();
        $reworkCount = DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'rework_required')->count();
        $closedCount = DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'closed')->count();
        $defectsCount = DB::table('defects')->where('client_id', $clientId)->where('status', 'open')->count();

        $completionRate = $totalScheduled > 0 ? round(($closedCount / $totalScheduled) * 100) : 0;

        $recentInstances = DB::table('checklist_instances')
            ->leftJoin('outlets', 'checklist_instances.outlet_id', '=', 'outlets.id')
            ->leftJoin('users as submitter', 'checklist_instances.assignee_id', '=', 'submitter.id')
            ->where('checklist_instances.client_id', $clientId)
            ->select('checklist_instances.*', 'outlets.name as outlet_name', 'submitter.name as submitter_name')
            ->orderBy('checklist_instances.created_at', 'desc')
            ->limit(8)
            ->get();

        $outlets = DB::table('outlets')
            ->where('client_id', $clientId)
            ->where('status', 'active')
            ->get();

        return view('dashboard.index', compact(
            'totalScheduled',
            'dueCount',
            'pendingCount',
            'reworkCount',
            'closedCount',
            'defectsCount',
            'completionRate',
            'recentInstances',
            'outlets'
        ));
    }
}
