<!DOCTYPE html>
<html>
<head>
    <title>Form Pengunjung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold text-center mb-6">Form Pengambilan Antrian</h2>
@if ($errors->any())
    <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form method="POST" action="{{ route('ambil') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Nama Lengkap</label>
            <input type="text" name="nama" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Alamat</label>
            <input type="text" name="alamat" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">No HP</label>
            <input type="text" name="no_hp" class="w-full border px-3 py-2 rounded" required>
        </div>
        <label class="block mb-2 font-semibold">Kategori Pengunjung</label>

        <select name="priority" class="w-full border rounded-lg p-3">
    <option value="1">Difabel</option>
    <option value="0" selected>Umum</option>
    </select>

        <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Simpan & Ambil Nomor
        </button>
    </form>
</div>

</body>
</html>
