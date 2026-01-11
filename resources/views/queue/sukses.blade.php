<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sukses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-emerald-600 text-white flex items-center justify-center h-screen text-center">

<div>
    <h1 class="text-4xl font-bold mb-4">
        Nomor Antrian Anda
    </h1>

    <div class="text-[120px] font-extrabold">
        {{ $queue->nomor_antrian }}
    </div>

    <p class="text-xl mt-4">
        Prioritas:
        <b>{{ $queue->priority == 1 ? 'Difabel' : 'Umum' }}</b>
    </p>

    <a href="{{ route('queue.index') }}"
       class="inline-block mt-6 bg-white text-emerald-600 px-6 py-3 rounded-xl">
       Kembali
    </a>
</div>

</body>
</html>
