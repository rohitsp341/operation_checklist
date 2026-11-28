<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $users = DB::table('users')
            ->leftJoin('outlets', 'users.outlet_id', '=', 'outlets.id')
            ->where('users.client_id', $clientId)
            ->select('users.*', 'outlets.name as outlet_name')
            ->orderBy('users.id', 'asc')
            ->get();

        $outlets = DB::table('outlets')->where('client_id', $clientId)->where('status', 'active')->get();

        return view('users.index', compact('users', 'outlets'));
    }

    public function store(Request $request)
    {
        $clientId = Session::get('client_id', 1);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:super_admin,admin,supervisor,auditor,staff',
            'password' => 'required|min:6',
        ]);

        DB::table('users')->insert([
            'client_id' => $clientId,
            'name' => trim($request->input('name')),
            'email' => trim($request->input('email')),
            'phone' => trim($request->input('phone')),
            'role' => $request->input('role'),
            'outlet_id' => $request->input('outlet_id') ?: null,
            'password' => password_hash($request->input('password'), PASSWORD_BCRYPT),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User added successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $user = DB::table('users')->where('id', $id)->where('client_id', $clientId)->first();

        if ($user) {
            $newStatus = ($user->status === 'active') ? 'inactive' : 'active';
            DB::table('users')->where('id', $id)->where('client_id', $clientId)->update([
                'status' => $newStatus,
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User status updated.');
    }
}
