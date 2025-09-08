<x-app-layout>

    <form action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data"
        class="max-w-2xl mx-auto p-6 mt-10 2xl:mt-20 rounded-2xl border border-zinc-800 bg-gradient-to-tr from-black to-zinc-900 shadow-lg">
        @csrf

        <h2 class="text-2xl font-semibold mb-4 text-white">Form Pinjaman Barang</h2>

        <label class="block mb-3">
            <span class="text-sm text-zinc-300">Nama peminjam</span>
            <input type="text" name='nama_peminjam' placeholder="Masukkan nama peminjam" required
                class="mt-1 block w-full rounded-lg bg-transparent border border-zinc-700 px-3 py-2 text-white placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-600" />
        </label>

        <label class="block mb-3">
            <span class="text-sm text-zinc-300">Barang yang dipinjam</span>
            <input type="text" name='nama_produk' placeholder="Masukkan nama barang yang dipinjam" required
                class="mt-1 block w-full rounded-lg bg-transparent border border-zinc-700 px-3 py-2 text-white placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-600" />
        </label>

        <label class="block mb-3">
            <span class="text-sm text-zinc-300">Tanggal peminjaman</span>
            <input type="date" name="tanggal_peminjaman" required
                class="mt-1 block w-full rounded-lg bg-transparent border border-zinc-700 px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-zinc-600" />
        </label>

        <label class="block mb-3">
            <span class="text-sm text-zinc-300">Tanggal pengembalian</span>
            <input type="date" name="tanggal_pengembalian" placeholder="" required
                class="mt-1 block w-full rounded-lg bg-transparent border border-zinc-700 px-3 py-2 text-white placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-zinc-600" />
        </label>

        <div class="flex items-center gap-2">
            <a href="/" class="px-12 py-2 rounded-lg border border-zinc-700 text-center text-sm text-zinc-300 hover:bg-zinc-800">
                Batal
            </a>
            <button type="submit"
                class="px-12 py-2 rounded-lg bg-blue-700 text-white text-center text-sm hover:brightness-110">
                Kirim
            </button>
        </div>
    </form>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const previewWrap = document.getElementById('imgPreview');
            const previewEl = document.getElementById('previewEl');

            if (!file) {
                previewWrap.classList.add('hidden');
                previewEl.src = '#';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewEl.src = e.target.result;
                previewWrap.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    </script>

</x-app-layout>