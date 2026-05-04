<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Kasir Barokah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f7; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="glass w-full max-w-lg rounded-[32px] p-10 shadow-2xl">
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-bold tracking-tight">New Product.</h2>
            <p class="text-gray-500 mt-2">Add your items to the inventory.</p>
        </div>

        <form action="{{ route('produk.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Product Name</label>
                <input type="text" name="nama_produk" required class="w-full bg-gray-50/50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="e.g. Minyak Goreng 2L">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Price (Rp)</label>
                    <input type="number" name="harga" required class="w-full bg-gray-50/50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="15000">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Stock</label>
                    <input type="number" name="stok" required class="w-full bg-gray-50/50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="10">
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <a href="/produk" class="flex-1 text-center py-4 rounded-2xl font-semibold text-gray-500 hover:bg-gray-100 transition">Cancel</a>
                <button type="submit" class="flex-[2] bg-[#0071E3] text-white py-4 rounded-2xl font-semibold shadow-lg shadow-blue-500/30 hover:scale-[1.02] active:scale-[0.98] transition-all">
                    Save Product
                </button>
            </div>
        </form>
    </div>
</body>
</html>