<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');

        $notifications = DB::table('notifications')
            ->where('client_id', $clientId)
            ->where('recipient_id', $userId)
            ->orderBy('sent_at', 'desc')
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, $id)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');

        DB::table('notifications')
            ->where('id', $id)
            ->where('client_id', $clientId)
            ->where('recipient_id', $userId)
            ->update([
                'is_read' => 1,
                'updated_at' => now(),
            ]);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $userId = Session::get('user_id');

        DB::table('notifications')
            ->where('client_id', $clientId)
            ->where('recipient_id', $userId)
            ->update([
                'is_read' => 1,
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function updateSettings(Request $request)
    {
        $clientId = Session::get('client_id', 1);
        $settings = $request->input('settings', []);

        foreach ($settings as $id => $data) {
            DB::table('notification_settings')
                ->where('id', $id)
                ->where('client_id', $clientId)
                ->update([
                    'reminder_offset_minutes' => isset($data['offset']) ? (int)$data['offset'] : 15,
                    'is_enabled' => isset($data['enabled']) ? 1 : 0,
                    'updated_at' => now(),
                ]);
        }

        return redirect()->back()->with('success', 'Notification settings saved.');
    }
}
