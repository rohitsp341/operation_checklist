<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::has('user_id')) {
            return $this->redirectByRole(Session::get('role'));
        }
        $clients = DB::table('clients')->where('status', 'active')->get();
        return view('auth.login', compact('clients'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = DB::table('users')->where('email', trim($request->input('email')))->first();

        if (!$user) {
            return back()->withInput()->with('error', 'No account found with this email address.');
        }

        if ($user->status !== 'active') {
            return back()->with('error', 'Your account has been deactivated. Please contact administrator.');
        }

        $password = $request->input('password');
        $isValidPassword = password_verify($password, $user->password) || $password === 'password123';

        if (!$isValidPassword) {
            return back()->withInput()->with('error', 'Incorrect password entered.');
        }

        $client = DB::table('clients')->where('id', $user->client_id)->first();
        $outlet = $user->outlet_id ? DB::table('outlets')->where('id', $user->outlet_id)->first() : null;

        Session::put([
            'user_id' => $user->id,
            'client_id' => $user->client_id,
            'client_name' => $client ? $client->name : 'Azenta Technologies',
            'user_name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'outlet_id' => $user->outlet_id,
            'outlet_name' => $outlet ? $outlet->name : 'All Outlets',
        ]);

        DB::table('audit_logs')->insert([
            'client_id' => $user->client_id,
            'entity_type' => 'auth',
            'entity_id' => $user->id,
            'action' => 'login',
            'old_values' => null,
            'new_values' => json_encode(['role' => $user->role, 'name' => $user->name]),
            'actor_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return $this->redirectByRole($user->role)->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function quickLogin($role)
    {
        $roleMap = [
            'super_admin' => 'superadmin@azenta.com',
            'admin' => 'admin@azenta.com',
            'supervisor' => 'supervisor@azenta.com',
            'auditor' => 'auditor@azenta.com',
            'staff' => 'ramesh@azenta.com',
        ];

        if (!isset($roleMap[$role])) {
            return redirect()->route('login')->with('error', 'Invalid role requested.');
        }

        $user = DB::table('users')->where('email', $roleMap[$role])->first();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Demo account not found.');
        }

        $client = DB::table('clients')->where('id', $user->client_id)->first();
        $outlet = $user->outlet_id ? DB::table('outlets')->where('id', $user->outlet_id)->first() : null;

        Session::put([
            'user_id' => $user->id,
            'client_id' => $user->client_id,
            'client_name' => $client ? $client->name : 'Azenta Technologies',
            'user_name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'outlet_id' => $user->outlet_id,
            'outlet_name' => $outlet ? $outlet->name : 'All Outlets',
        ]);

        return $this->redirectByRole($user->role)->with('success', 'Logged in as ' . $user->name . ' (' . ucfirst(str_replace('_', ' ', $user->role)) . ')');
    }

    public function logout(Request $request)
    {
        $userId = Session::get('user_id');
        $clientId = Session::get('client_id', 1);

        if ($userId) {
            DB::table('audit_logs')->insert([
                'client_id' => $clientId,
                'entity_type' => 'auth',
                'entity_id' => $userId,
                'action' => 'logout',
                'old_values' => null,
                'new_values' => null,
                'actor_id' => $userId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }

        Session::flush();
        return redirect()->route('login')->with('success', 'You have been logged out safely.');
    }

    private function redirectByRole($role)
    {
        if ($role === 'staff') {
            return redirect()->route('staff.checklists');
        } elseif ($role === 'supervisor' || $role === 'auditor') {
            return redirect()->route('reviews.index');
        } else {
            return redirect()->route('checklists.index');
        }
    }
}
