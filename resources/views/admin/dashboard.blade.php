<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

<div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Dashboard Admin</h2>
        <a href="{{ route('admin.logout') }}"
           class="bg-red-600 text-white px-4 py-2 rounded">
           Logout
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border text-center">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Nomor</th>
                <th>Nama</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Ubah Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($antrianHarian as $q)
            <tr class="border-b">
                <td class="p-2 font-bold">{{ $q->nomor_antrian }}</td>
                <td>{{ $q->nama }}</td>

                <!-- LABEL PRIORITAS -->
                <td>
                    @if($q->priority == 1)
                        <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs">
                            Difabel
                        </span>
                    @else
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs">
                            Umum
                        </span>
                    @endif
                </td>

                <td>{{ ucfirst($q->status) }}</td>

                <td>
                    <form method="POST" action="{{ route('admin.updateStatus', $q->id) }}">
                        @csrf
                        <select name="status" class="border px-2 py-1 rounded">
                            <option value="menunggu" {{ $q->status=='menunggu'?'selected':'' }}>Menunggu</option>
                            <option value="dilayani" {{ $q->status=='dilayani'?'selected':'' }}>Dilayani</option>
                            <option value="selesai" {{ $q->status=='selesai'?'selected':'' }}>Selesai</option>
                        </select>

                        <button class="bg-blue-600 text-white px-3 py-1 rounded ml-2">
                            Simpan
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
</body>
</html>
