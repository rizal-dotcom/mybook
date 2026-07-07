<header class="bg-white h-16 border-b flex items-center justify-between px-6">

    <div>

        <input
            type="text"
            placeholder="Cari menu atau transaksi..."
            class="border rounded-lg px-4 py-2 w-96">

    </div>

    <div class="flex items-center gap-4">

        <span>PT Demo</span>

        <span>Cabang Utama</span>

        <span>{{ auth()->user()->name ?? 'Guest' }}</span>

    </div>

</header>