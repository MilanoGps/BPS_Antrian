<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    // Nama tabel (opsional, karena Laravel sudah otomatis plural)
    protected $table = 'queues';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Tipe primary key
    protected $keyType = 'int';

    // Aktifkan timestamps
    public $timestamps = true;

    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = [
    'nama',
    'alamat',
    'no_hp',
    'nomor_antrian',
    'priority',
    'status',
];

    // Casting tipe data
    protected $casts = [
        'nomor_antrian' => 'integer',
        'waktu_ambil' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Default atribut jika tidak diisi
    protected $attributes = [
        'status' => 'menunggu',
    ];

    /* =========================
       SCOPE (FILTER DATA)
       ========================= */

    // Ambil hanya antrian yang menunggu
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    // Ambil yang sedang dilayani
    public function scopeDilayani($query)
    {
        return $query->where('status', 'dilayani');
    }

    // Ambil yang sudah selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    /* =========================
       HELPER FUNCTION
       ========================= */

    // Ambil nomor terakhir
    public static function nomorTerakhir()
    {
        return self::max('nomor_antrian') ?? 0;
    }

    // Generate nomor antrian baru
    public static function ambilNomorBaru($nama = null)
    {
        return self::create([
            'nama' => $nama,
            'nomor_antrian' => self::nomorTerakhir() + 1,
            'status' => 'menunggu'
        ]);
    }

    // Ubah status jadi dilayani
    public function layani()
    {
        $this->update([
            'status' => 'dilayani'
        ]);
    }

    // Ubah status jadi selesai
    public function selesai()
    {
        $this->update([
            'status' => 'selesai'
        ]);
    }

    // Hitung estimasi waktu tunggu (dalam menit)
    public function estimasiWaktu(int $durasiPerOrang = 5)
    {
        return self::where('status', 'menunggu')
            ->where('nomor_antrian', '<', $this->nomor_antrian)
            ->count() * $durasiPerOrang;
    }
}
