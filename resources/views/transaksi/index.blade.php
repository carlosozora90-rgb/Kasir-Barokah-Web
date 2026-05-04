<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Barokah - Terminal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f7; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="h-screen overflow-hidden flex flex-col">

    <nav class="glass border-b p-4 flex justify-between items-center px-8 z-50">
        <div class="flex items-center gap-4">
            <h1 class="text-xl font-bold italic">Barokah<span class="text-blue-600">.POS</span></h1>
            
            <div class="flex gap-2">
                <a href="/produk" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-full text-xs font-bold transition-all shadow-sm">
                    📦 Open Inventory
                </a>

                @if(auth()->user()->role == 'admin')
                <a href="/petugas" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 px-4 py-2 rounded-full text-xs font-bold transition-all shadow-sm">
                    👥 Manage Staff
                </a>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-6">
            <div class="text-sm font-semibold bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full border border-blue-100" id="live-clock">
                00:00:00
            </div>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-400 hover:text-red-600 text-[10px] font-bold uppercase tracking-widest transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="flex flex-1 overflow-hidden">
        <div class="w-2/3 p-6 overflow-y-auto grid grid-cols-2 lg:grid-cols-3 gap-6 bg-gray-50/50">
            @forelse($produk as $p)
            <div onclick="tambahKeKeranjang({{ $p->id }}, '{{ $p->nama_produk }}', {{ $p->harga }}, {{ $p->stok }})" 
                 class="glass p-5 rounded-[28px] cursor-pointer hover:scale-[1.03] active:scale-95 transition-all shadow-sm border border-transparent hover:border-blue-500 group relative overflow-hidden">
                <div class="absolute top-0 right-0 p-3">
                    <span class="text-[10px] font-bold {{ $p->stok < 10 ? 'text-red-500' : 'text-green-500' }} bg-white/80 px-2 py-1 rounded-lg">
                        Qty: {{ $p->stok }}
                    </span>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-4 text-blue-600 font-bold">
                    {{ substr($p->nama_produk, 0, 1) }}
                </div>
                <h3 class="font-bold text-gray-800 text-lg group-hover:text-blue-600 transition-colors">{{ $p->nama_produk }}</h3>
                <p class="text-xl font-black mt-1 text-gray-900">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
            </div>
            @empty
            <div class="col-span-3 text-center py-20 text-gray-400 italic">Gudang kosong, bro. Isi dulu di Inventory!</div>
            @endforelse
        </div>

        <div class="w-1/3 glass border-l flex flex-col shadow-2xl">
            <div class="p-8 flex-1 overflow-y-auto">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-black tracking-tight">Current Order</h2>
                    <button onclick="kosongkanKeranjang()" class="text-xs text-red-500 font-bold hover:underline">Clear All</button>
                </div>
                <div id="cart-items" class="space-y-4">
                    <div class="text-center py-20">
                        <div class="text-4xl mb-4">🛒</div>
                        <p class="text-gray-400 font-medium">Belum ada barang, nih.</p>
                    </div>
                </div>
            </div>

            <div class="p-8 border-t bg-white/50 backdrop-blur-md">
                <div class="space-y-3 mb-8">
                    <div class="flex justify-between text-gray-500 font-medium">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-gray-500 font-medium">
                        <span>Pajak (0%)</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="flex justify-between text-3xl font-black text-gray-900 pt-3 border-t border-gray-100">
                        <span>Total</span>
                        <span id="total" class="text-blue-600">Rp 0</span>
                    </div>
                </div>
                <button onclick="checkout()" class="w-full bg-[#0071E3] text-white py-5 rounded-[22px] font-bold text-xl hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 active:scale-95">
                    Pay Now
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = {};

        function tambahKeKeranjang(id, nama, harga, stokMaks) {
            if (cart[id]) {
                if (cart[id].qty >= stokMaks) return alert('Stok habis, bro!');
                cart[id].qty++;
            } else {
                cart[id] = { nama, harga, qty: 1 };
            }
            renderCart();
        }

        function kosongkanKeranjang() {
            cart = {};
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            container.innerHTML = '';
            let total = 0;

            if (Object.keys(cart).length === 0) {
                container.innerHTML = '<div class="text-center py-20 text-gray-400">Keranjang kosong.</div>';
            }

            for (let id in cart) {
                const item = cart[id];
                total += item.harga * item.qty;
                container.innerHTML += `
                    <div class="flex justify-between items-center bg-white p-4 rounded-2xl shadow-sm border border-gray-100 animate-fade-in">
                        <div>
                            <div class="font-bold text-gray-800">${item.nama}</div>
                            <div class="text-xs text-gray-500 font-semibold">${item.qty} x Rp ${item.harga.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="font-black text-blue-600">Rp ${(item.harga * item.qty).toLocaleString('id-ID')}</div>
                    </div>
                `;
            }

            document.getElementById('total').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('subtotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        async function checkout() {
            if (Object.keys(cart).length === 0) return alert('Pilih barang dulu, Bos!');
            
            if (!confirm('Proses pembayaran sekarang?')) return;

            try {
                const response = await fetch('/kasir/simpan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ items: cart })
                });

                if (response.ok) {
                    alert('🔥 Pembayaran Berhasil! Stok sudah dipotong.');
                    location.reload(); 
                } else {
                    alert('Gagal memproses transaksi. Cek Controller lu!');
                }
            } catch (error) {
                alert('Server Error: ' + error.message);
            }
        }

        function updateClock() {
            const now = new Date();
            document.getElementById('live-clock').innerText = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit', second:'2-digit'});
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>