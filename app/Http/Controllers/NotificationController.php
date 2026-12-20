<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $filter = (string) $request->input('filter', 'all');
        $user = auth()->user();

        $query = $user->notifications()->orderByDesc('created_at');
        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20)->withQueryString();
        $unreadCount = $user->unreadNotifications()->count();

        return view('pages.notification.index', get_defined_vars());
    }

    public function read($id)
    {
        DB::beginTransaction();

        try {
            $notification = auth()->user()->notifications()->where('id', $id)->firstOrFail();
            if ($notification->read_at === null) {
                $notification->markAsRead();
            }

            DB::commit();

            $targetUrl = $notification->data['url'] ?? null;
            if ($targetUrl) {
                return redirect()->to($targetUrl);
            }

            Session::flash('notification', ['level' => 'success', 'message' => 'Notifikasi ditandai sudah dibaca.']);

            return redirect()->route('notification.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memperbarui notifikasi.']);

            return redirect()->back();
        }
    }

    public function readAll()
    {
        DB::beginTransaction();

        try {
            auth()->user()->unreadNotifications->markAsRead();

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Semua notifikasi ditandai sudah dibaca.']);

            return redirect()->route('notification.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal menandai notifikasi.']);

            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $notification = auth()->user()->notifications()->where('id', $id)->firstOrFail();
            $notification->delete();

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Notifikasi berhasil dihapus.']);

            return redirect()->route('notification.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal menghapus notifikasi.']);

            return redirect()->back();
        }
    }
}
