<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Barokah - Pro Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: radial-gradient(circle at top right, #ffffff, #f5f5f7); min-height: 100vh; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .liquid-button { transition: all 0.3s ease; box-shadow: 0 4px 14px 0 rgba(0, 118, 227, 0.39); }
        .table-row-hover:hover { background: rgba(255, 255, 255, 0.4); transform: scale(1.002); transition: all 0.2s ease; }
    </style>
</head>
<body class="text-[#1D1D1F] antialiased">

    <nav class="sticky top-0 z-50 glass border-b border-gray-200/50">
        <div class="max-w-6xl mx-auto px-8 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-black rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-xl">B</span>
                </div>
                <h1 class="text-xl font-bold tracking-tight">Barokah<span class="text-blue-600">.</span></h1>
            </div>
            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="/produk" class="text-blue-600 font-bold border-b-2 border-blue-600 pb-1">Inventory</a>
                
                <a href="/kasir" class="bg-black text-white px-5 py-2 rounded-full font-semibold hover:bg-gray-800 transition shadow-md">
                    💰 Open Cashier
                </a>

                <a href="{{ route('produk.create') }}" class="liquid-button bg-[#0071E3] text-white px-5 py-2 rounded-full font-semibold">
                    + Add Product
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline ml-2">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 text-[10px] font-bold tracking-widest uppercase transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto mt-16 px-8">
        <div class="flex justify-between items-start mb-12">
            <div>
                <h2 class="text-5xl font-extrabold tracking-tighter mb-3 italic text-gray-900">Inventory Control.</h2>
                <p class="text-gray-500 text-xl font-light">Management made <span class="text-black font-medium">effortless.</span></p>
            </div>
            <div class="flex gap-4">
                <div class="glass p-4 rounded-3xl min-w-[140px] text-center">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total SKU</span>
                    <p class="text-3xl font-semibold mt-1">{{ $semuaProduk->count() }}</p>
                </div>
            </div>
        </div>

        <div class="glass rounded-[32px] overflow-hidden shadow-2xl mb-20">
            <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white/30">
                <h3 class="font-semibold text-lg">Current Stock Status</h3>
                
                <form action="/produk" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Find items..." 
                           class="bg-white/50 border border-gray-200 rounded-full px-4 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none w-64">
                    <button type="submit" class="bg-gray-900 text-white px-4 py-1.5 rounded-full text-xs font-bold hover:bg-black transition">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="/produk" class="text-gray-400 hover:text-red-500 transition px-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                </form>
            </div>
            
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-bold text-gray-400 uppercase tracking-[0.15em]">
                        <th class="px-10 py-6">Product Details</th>
                        <th class="px-10 py-6 text-right">Available</th>
                        <th class="px-10 py-6 text-right">Price</th>
                        <th class="px-10 py-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($semuaProduk as $item)
                    <tr class="table-row-hover group border-t border-gray-100/50">
                        <td class="px-10 py-8">
                            <div class="font-semibold text-lg text-gray-900">
                                @if(request('search'))
                                    {!! str_ireplace(request('search'), '<span class="bg-yellow-200 px-1 rounded">'.request('search').'</span>', $item->nama_produk) !!}
                                @else
                                    {{ $item->nama_produk }}
                                @endif
                            </div>
                            <div class="text-[10px] text-gray-400 font-normal mt-1">UUID: {{ strtoupper(substr(md5($item->id), 0, 8)) }}</div>
                        </td>
                        <td class="px-10 py-8 text-right text-lg">
                            <span class="{{ $item->stok < 5 ? 'text-red-500 font-bold' : 'text-gray-900' }}">
                                {{ $item->stok }}
                            </span>
                            <span class="text-xs text-gray-400 font-normal ml-1">unit</span>
                        </td>
                        <td class="px-10 py-8 text-right font-semibold text-lg text-blue-600">
                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                        <td class="px-10 py-8 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('produk.edit', $item->id) }}" class="opacity-0 group-hover:opacity-100 bg-gray-100 text-gray-600 px-4 py-1.5 rounded-full text-xs font-bold hover:bg-gray-200 transition">Edit</a>
                                <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus barang ini?')" class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-600 px-2 py-1.5 text-xs font-bold transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-10 py-24 text-center">
                            <div class="text-gray-300 text-5xl mb-4">🔍</div>
                            <div class="text-gray-400 italic">No products found for "{{ request('search') }}"</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>