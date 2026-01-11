<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Antrian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-200 h-screen overflow-hidden">

<!-- ================= HEADER ================= -->
<header class="h-[90px] bg-white/90 backdrop-blur shadow flex items-center">
    <div class="max-w-7xl mx-auto w-full px-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-slate-800">
            Sistem Antrian Pengunjung
        </h1>
        <div class="flex gap-4">
            <a href="{{ route('admin.login') }}"
               class="px-6 py-3 rounded-xl text-lg bg-slate-800 text-white hover:bg-slate-700">
                Login Admin
            </a>
            <a href="{{ route('ambil.form') }}"
               class="px-6 py-3 rounded-xl text-lg bg-emerald-600 text-white hover:bg-emerald-500">
                Ambil Antrian
            </a>
        </div>
    </div>
</header>

<!-- ================= MAIN ================= -->
<main class="h-[calc(100vh-90px)] flex items-center">
    <div class="w-full max-w-7xl mx-auto px-8 grid grid-rows-[auto_1fr] gap-8">

        <!-- ===== SEDANG DILAYANI ===== -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 text-white rounded-3xl shadow-2xl p-10 text-center">
            <h2 class="text-xl tracking-widest uppercase opacity-90 mb-2">
                Sedang Dilayani
            </h2>

            @if($sedangDilayani)
                <div class="text-[110px] font-extrabold">
                    {{ $sedangDilayani->nomor_antrian }}
                </div>
                <p class="text-3xl font-semibold mt-2">
                    {{ $sedangDilayani->nama }}
                </p>

                @if($sedangDilayani->priority == 1)
                    <span class="inline-block mt-3 px-6 py-2 bg-red-500 rounded-full text-xl font-bold">
                        DIFABEL
                    </span>
                @endif
            @else
                <p class="text-3xl mt-6 opacity-90">
                    Belum ada antrian
                </p>
            @endif
        </div>

        <!-- ===== GRID ===== -->
        <div class="grid md:grid-cols-2 gap-10 h-full">

            <!-- ===== MENUNGGU ===== -->
            <div class="bg-white rounded-3xl shadow-xl p-8 flex flex-col">

                <h3 class="font-bold text-slate-700 text-2xl mb-4">
                    Antrian Menunggu
                </h3>

                <div class="flex-1 overflow-hidden rounded-2xl border relative">
                    <div id="scroll-waiting" class="absolute inset-0">

                        <table class="w-full text-xl text-center">
                            <thead class="bg-yellow-100 sticky top-0">
                                <tr>
                                    <th class="py-4">No</th>
                                    <th>Nama</th>
                                    <th>Estimasi</th>
                                </tr>
                            </thead>

                            <tbody>
                            @forelse($menunggu as $i => $m)
                                <tr class="border-t">
                                    <td class="py-5 font-bold text-2xl">
                                        {{ $m->nomor_antrian }}
                                    </td>

                                    <td>
                                        <div class="flex justify-center items-center gap-3">
                                            <span>{{ $m->nama }}</span>

                                            @if($m->priority == 1)
                                                <span class="px-3 py-1 bg-red-500 text-white text-sm font-bold rounded-full">
                                                    DIFABEL
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-slate-200 text-slate-700 text-sm rounded-full">
                                                    UMUM
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        {{ ($i + 1) * $estimasi }} menit
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-10 text-slate-400">
                                        Tidak ada antrian
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            <!-- ===== SELESAI ===== -->
            <div class="bg-white rounded-3xl shadow-xl p-8 flex flex-col">

                <h3 class="font-bold text-slate-700 text-2xl mb-4">
                    Telah Dilayani
                </h3>

                <div class="flex-1 overflow-hidden rounded-2xl border">
                    <table class="w-full text-xl text-center">
                        <thead class="bg-slate-200">
                            <tr>
                                <th class="py-4">No</th>
                                <th>Nama</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($selesai->take(5) as $s)
                            <tr class="border-t">
                                <td class="py-5 font-bold text-2xl">
                                    {{ $s->nomor_antrian }}
                                </td>
                                <td>{{ $s->nama }}</td>
                                <td class="text-emerald-600 font-bold">
                                    Selesai
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-10 text-slate-400">
                                    Belum ada data
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</main>

<!-- ================= AUTO SCROLL ================= -->
<script>
    const scrollBox = document.getElementById('scroll-waiting');
    let scrollPos = 0;

    setInterval(() => {
        scrollPos += 1;
        scrollBox.style.transform = `translateY(-${scrollPos}px)`;

        if (scrollPos >= scrollBox.scrollHeight - scrollBox.parentElement.clientHeight) {
            scrollPos = 0;
        }
    }, 60);
</script>

</body>
</html>
