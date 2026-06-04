<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('notifications.index', compact('notifications'));
    }
    
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['dibaca' => true]);
        
        return redirect()->back()->with('success', 'Notifikasi ditandai sebagai dibaca.');
    }
    
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('dibaca', false)
            ->update(['dibaca' => true]);
            
        return redirect()->back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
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
        
        return redirect()->route('admin.notifications.index')->with('success', 'Notifikasi berhasil dikirim.');
    }
}
