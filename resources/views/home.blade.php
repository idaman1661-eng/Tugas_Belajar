<x-layout title="Home">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Berita Terbaru</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        @foreach ([['kategori' => 'Nasional', 'judul' => 'Pemerintah Dorong Transformasi Digital', 'isi' => 'Program digitalisasi nasional kini menjangkau daerah terpencil di seluruh Indonesia.', 'tanggal' => '27 Juni 2025'], ['kategori' => 'Teknologi', 'judul' => 'Startup Lokal Raih Pendanaan Besar', 'isi' => 'Sebuah startup teknologi asal Bandung berhasil menarik perhatian investor global.', 'tanggal' => '26 Juni 2025'], ['kategori' => 'Pendidikan', 'judul' => 'Kurikulum Baru 2025 Resmi Diberlakukan', 'isi' => 'Kemendikbud resmi memberlakukan kurikulum Merdeka Belajar versi terbaru.', 'tanggal' => '25 Juni 2025'], ['kategori' => 'Ekonomi', 'judul' => 'Inflasi Terkendali di Kuartal Kedua', 'isi' => 'Bank Indonesia merilis data inflasi yang menunjukkan stabilitas ekonomi nasional.', 'tanggal' => '24 Juni 2025']] as $berita)
            <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-500 hover:shadow-md transition">
                <span class="text-xs font-semibold text-red-600 uppercase">{{ $berita['kategori'] }}</span>
                <h3 class="text-base font-bold text-gray-800 mt-1 mb-2">{{ $berita['judul'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $berita['isi'] }}</p>
                <p class="text-xs text-gray-400 mt-3">{{ $berita['tanggal'] }}</p>
            </div>
        @endforeach

    </div>

</x-layout>
