<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $totalScheduled = DB::table('checklist_instances')->where('client_id', $clientId)->count();
        $closedCount = DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'closed')->count();
        $submittedCount = DB::table('checklist_instances')->where('client_id', $clientId)->whereNotNull('submitted_at')->count();
        $reworkCount = DB::table('checklist_instances')->where('client_id', $clientId)->where('status', 'rework_required')->count();
        $defectsCount = DB::table('defects')->where('client_id', $clientId)->count();

        $completionRate = $totalScheduled > 0 ? round(($closedCount / $totalScheduled) * 100, 1) : 0;
        $reworkRate = $submittedCount > 0 ? round(($reworkCount / $submittedCount) * 100, 1) : 0;
        $defectRate = $submittedCount > 0 ? round(($defectsCount / $submittedCount) * 100, 1) : 0;

        $outletPerformance = DB::table('outlets')
            ->where('outlets.client_id', $clientId)
            ->where('outlets.status', 'active')
            ->select(
                'outlets.id',
                'outlets.name',
                DB::raw('(SELECT COUNT(*) FROM checklist_instances WHERE outlet_id = outlets.id AND client_id = ' . (int)$clientId . ') as total'),
                DB::raw('(SELECT COUNT(*) FROM checklist_instances WHERE outlet_id = outlets.id AND client_id = ' . (int)$clientId . ' AND status = "closed") as closed'),
                DB::raw('(SELECT COUNT(*) FROM checklist_instances WHERE outlet_id = outlets.id AND client_id = ' . (int)$clientId . ' AND status = "rework_required") as rework')
            )->get();

        $recentDefects = DB::table('defects')
            ->leftJoin('checklist_points', 'defects.point_id', '=', 'checklist_points.id')
            ->leftJoin('users as assigned', 'defects.assigned_to', '=', 'assigned.id')
            ->where('defects.client_id', $clientId)
            ->select('defects.*', 'checklist_points.title as point_title', 'assigned.name as assigned_name')
            ->orderBy('defects.created_at', 'desc')
            ->limit(10)
            ->get();

        return view('reports.index', compact(
            'totalScheduled',
            'closedCount',
            'submittedCount',
            'completionRate',
            'reworkRate',
            'defectRate',
            'outletPerformance',
            'recentDefects'
        ));
    }
}
