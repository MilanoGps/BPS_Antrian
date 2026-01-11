<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;
use Carbon\Carbon;

class AdminController extends Controller
{
    private $username;
    private $password;

    public function __construct()
    {
        $this->username = env('ADMIN_USERNAME');
        $this->password = env('ADMIN_PASSWORD');
    }

    /* ================= LOGIN ================= */
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (
            $request->username == $this->username &&
            $request->password == $this->password
        ) {
            session(['admin_login' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau Password Salah!');
    }

    /* ================= LOGOUT ================= */
    public function logout()
    {
        session()->forget('admin_login');
        return redirect()->route('queue.index');
    }

    /* ================= DASHBOARD ================= */
    public function dashboard()
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $today = Carbon::today();

        $antrianHarian = Queue::whereDate('created_at', $today)
            ->orderBy('priority', 'desc')     // 🔴 DIFABEL DULU
            ->orderBy('nomor_antrian', 'asc') // 🔵 FIFO
            ->get();

        return view('admin.dashboard', compact('antrianHarian'));
    }

    /* ================= UPDATE STATUS ================= */
    public function updateStatus(Request $request, $id)
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $queue = Queue::findOrFail($id);
        $queue->status = $request->status;
        $queue->save();

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}
