<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barokah.POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f5f7] flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-[32px] shadow-2xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-10">
            <div class="w-12 h-12 bg-black rounded-xl mx-auto flex items-center justify-center mb-4">
                <span class="text-white font-bold text-2xl">B</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Welcome Back.</h1>
            <p class="text-gray-400 mt-2">Sign in to manage your inventory.</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 text-red-500 p-4 rounded-xl mb-6 text-sm font-medium text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                <input type="email" name="email" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="admin@barokah.com" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-[#0071E3] text-white py-4 rounded-2xl font-bold text-lg hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                Continue
            </button>
        </form>
    </div>
</body>
</html>