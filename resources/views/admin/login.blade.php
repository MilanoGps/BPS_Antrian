<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-6 text-center">Login Admin</h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

   <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf

    <input type="text" name="username" placeholder="Username"
        class="w-full border mb-4 px-3 py-2 rounded" required>

    <input type="password" name="password" placeholder="Password"
        class="w-full border mb-4 px-3 py-2 rounded" required>

    <div class="flex gap-3">
        <button type="submit"
            class="w-1/2 bg-gray-800 text-white py-2 rounded">
            Login
        </button>

        <a href="{{ route('queue.index') }}"
           class="w-1/2 text-center bg-gray-400 text-white py-2 rounded hover:bg-gray-500">
            Kembali
        </a>
    </div>
</form>

</div>

</body>
</html>
