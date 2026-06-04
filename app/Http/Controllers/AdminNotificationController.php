<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.notifications.index', compact('notifications'));
    }
    
    public function create()
    {
        $mahasiswa = \App\Models\User::role('mahasiswa')->get();
        return view('admin.notifications.create', compact('mahasiswa'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:info,deadline,absensi,logbook',
            'pesan' => 'required|string|max:500',
            'target' => 'required|in:all,specific',
            'mahasiswa_ids' => 'required_if:target,specific|array'
        ]);
        
        $userIds = $request->target === 'all' 
            ? \App\Models\User::role('mahasiswa')->pluck('id')
            : $request->mahasiswa_ids;
            
        foreach ($userIds as $userId) {
            Notification::create([
                'user_id' => $userId,
                'tipe' => $request->tipe,
                'pesan' => $request->pesan,
                'dibaca' => false
            ]);
        }
        
        return redirect()->route('admin.notifications.index')->with('success', 'Notifikasi berhasil dikirim ke ' . count($userIds) . ' mahasiswa.');
    }
}
