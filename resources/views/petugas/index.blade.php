<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - Barokah.POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f7; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="p-8">

    <nav class="max-w-6xl mx-auto mb-12 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-black italic">Barokah<span class="text-blue-600">.POS</span></h1>
            <a href="/produk" class="text-sm font-bold text-gray-400 hover:text-black transition">← Back to Inventory</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto">
        <div class="mb-10">
            <h2 class="text-4xl font-black tracking-tight text-gray-900">Manage Staff.</h2>
            <p class="text-gray-500 font-medium">Tambah atau hapus akses petugas kasir lu.</p>
        </div>

        <div class="glass p-8 rounded-[32px] mb-10 border border-white shadow-xl shadow-gray-200/50">
            <form action="{{ route('petugas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                @csrf
                <div class="md:col-span-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Name</label>
                    <input type="text" name="name" class="w-full bg-white border-none rounded-2xl px-4 py-3 mt-1 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" placeholder="Full Name" required>
                </div>
                <div class="md:col-span-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Email</label>
                    <input type="email" name="email" class="w-full bg-white border-none rounded-2xl px-4 py-3 mt-1 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" placeholder="email@barokah.com" required>
                </div>
                <div class="md:col-span-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Password</label>
                    <input type="password" name="password" class="w-full bg-white border-none rounded-2xl px-4 py-3 mt-1 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" placeholder="••••••••" required>
                </div>
                <div class="md:col-span-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Level</label>
                    <select name="level" class="w-full bg-white border-none rounded-2xl px-4 py-3 mt-1 outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="bg-black text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-gray-800 transition-all shadow-lg active:scale-95">
                    Add Staff
                </button>
            </form>
        </div>

        <div class="glass rounded-[32px] overflow-hidden border border-white shadow-2xl shadow-gray-200/50">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50">
                    <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                        <th class="px-8 py-5">Staff Member</th>
                        <th class="px-8 py-5">Access Level</th>
                        <th class="px-8 py-5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($semuaPetugas as $p)
                    <tr class="hover:bg-white/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="font-bold text-gray-800">{{ $p->name }}</div>
                            <div class="text-xs text-gray-400">{{ $p->email }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter border border-blue-100">
                                {{ $p->level ?? 'petugas' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <form action="{{ route('petugas.destroy', $p->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-bold transition" onclick="return confirm('Pecat petugas ini?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>