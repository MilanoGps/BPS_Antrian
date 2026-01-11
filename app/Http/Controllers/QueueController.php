<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    /**
     * =============================
     * HALAMAN UTAMA ANTRIAN
     * =============================
     */
    public function index()
    {
        // 🔵 Antrian yang sedang dilayani (1 terakhir)
        $sedangDilayani = Queue::where('status', 'dilayani')
            ->orderBy('updated_at', 'desc')
            ->first();

        // 🟡 Antrian menunggu
        // PRIORITY QUEUE:
        // 1 = Difabel (lebih dulu)
        // FIFO untuk nomor antrian
        $menunggu = Queue::where('status', 'menunggu')
            ->orderBy('priority', 'desc')      // DIFABEL DULU
            ->orderBy('nomor_antrian', 'asc')  // FIFO
            ->get();

        // 🟢 TOP 5 antrian selesai terakhir
        // Ditampilkan dari terbesar → terkecil
        $selesai = Queue::where('status', 'selesai')
            ->orderBy('nomor_antrian', 'desc')
            ->limit(5)
            ->get();

        $estimasi = 5; // menit per orang

        return view('queue.index', compact(
            'sedangDilayani',
            'menunggu',
            'selesai',
            'estimasi'
        ));
    }

    /**
     * =============================
     * FORM AMBIL ANTRIAN
     * =============================
     */
    public function formAmbil()
    {
        return view('queue.form');
    }

    /**
     * =============================
     * PROSES AMBIL ANTRIAN
     * =============================
     */
    public function ambil(Request $request)
    {
        // dd('MASUK CONTROLLER', $request->all());
    //      logger('REQUEST MASUK', $request->all());

    // return 'OK';
        $request->validate([
    'nama'     => 'required|string|max:100',
    'alamat'   => 'required|string|max:255',
    'no_hp'    => 'required|string|max:20',
    'priority' => 'required|in:0,1',
]);


        // Ambil nomor antrian terakhir
        $lastNumber = Queue::max('nomor_antrian') ?? 0;

        // Simpan ke database
        $queue = Queue::create([
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'nomor_antrian' => $lastNumber + 1,
            'priority'      => $request->priority,
            'status'        => 'menunggu',
        ]);

        return view('queue.sukses', compact('queue'));
    }
}
