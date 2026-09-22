<?php

namespace App\Http\Controllers\Admin\villa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ServiceChatController extends Controller
{
    /**
     * Menampilkan halaman khusus pengelolaan pusat layanan & kendala tamu
     */
    public function indexManagement()
    {
        $tableName = Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';
        
        $allServices = DB::table($tableName)
            ->leftJoin('users', "{$tableName}.user_id", '=', 'users.id')
            ->select("{$tableName}.*", 'users.name as guest_name', 'users.poto_profile as guest_photo', 'users.email as guest_email')
            ->orderBy("{$tableName}.created_at", 'asc')
            ->get();
            
        $guestServicesGrouped = $allServices->groupBy('user_id');

        return view('admin.villa.service_management', compact('guestServicesGrouped'));
    }

    /**
     * Mengambil data kendala / chat tamu untuk keperluan auto-polling real-time admin
     */
    public function fetchMessages()
    {
        $tableName = Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';
        
        $allServices = DB::table($tableName)
            ->leftJoin('users', "{$tableName}.user_id", '=', 'users.id')
            ->select("{$tableName}.*", 'users.name as guest_name', 'users.poto_profile as guest_photo', 'users.email as guest_email')
            ->orderBy("{$tableName}.created_at", 'asc')
            ->get();
            
        $guestServicesGrouped = $allServices->groupBy('user_id');
        $unreadServiceCount = DB::table($tableName)->where('status', 'pending')->count();

        return response()->json([
            'grouped' => $guestServicesGrouped,
            'unread'  => $unreadServiceCount
        ]);
    }

    /**
     * Membalas pesan kendala dari tamu
     */
    public function replyMessage(Request $request, $id)
    {
        $request->validate([
            'admin_reply' => 'required|string|max:1000',
        ]);

        $tableName = Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';

        DB::table($tableName)->where('id', $id)->update([
            'admin_reply'      => $request->admin_reply,
            'status'           => 'resolved',
            'admin_replied_at' => now(),
            'updated_at'       => now(),
        ]);

        return back()->with('success', 'Balasan kendala berhasil dikirim ke tamu.');
    }

    /**
     * Menghapus balasan admin saja (membatalkan balasan)
     */
    public function deleteReply($id)
    {
        $tableName = Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';
        
        DB::table($tableName)->where('id', $id)->update([
            'admin_reply' => null,
            'status'      => 'pending',
            'updated_at'  => now(),
        ]);

        return response()->json(['success' => true]);
    }
}