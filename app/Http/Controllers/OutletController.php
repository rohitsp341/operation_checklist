<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OutletController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $outlets = DB::table('outlets')
            ->where('client_id', $clientId)
            ->select(
                'outlets.*',
                DB::raw('(SELECT COUNT(*) FROM users WHERE outlet_id = outlets.id AND client_id = ' . (int)$clientId . ') as staff_count'),
                DB::raw('(SELECT COUNT(*) FROM checklist_instances WHERE outlet_id = outlets.id AND client_id = ' . (int)$clientId . ') as checklist_count')
            )
            ->orderBy('id', 'asc')
            ->get();

        return view('outlets.index', compact('outlets'));
    }

    public function store(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:100',
        ]);

        DB::table('outlets')->insert([
            'client_id' => $clientId,
            'name' => trim($request->input('name')),
            'code' => trim($request->input('code')),
            'address' => trim($request->input('address')),
            'city' => trim($request->input('city')),
            'timezone' => $request->input('timezone', 'Asia/Kolkata'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('outlets.index')->with('success', 'Outlet location added successfully.');
    }

    public function delete($id)
    {
        $clientId = Session::get('client_id', 1);
        DB::table('outlets')->where('id', $id)->where('client_id', $clientId)->delete();
        return redirect()->route('outlets.index')->with('success', 'Outlet removed.');
    }
}
