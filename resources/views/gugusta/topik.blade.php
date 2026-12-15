<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bank Topik - SIPETA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50/50 font-sans text-slate-800 antialiased">

    @php
        $userLogin = Auth::user();
        $namaUser = $userLogin->nama ?? ($userLogin->name ?? 'Admin Gugus TA');
        $emailUser = $userLogin->email ?? 'admin@politala.ac.id';
        $parts = preg_split('/\s+/', trim($namaUser));
        $inisial = strtoupper(substr($parts[0] ?? 'AG', 0, 1) . substr($parts[1] ?? '', 0, 1));
        if (strlen($inisial) < 2) {
            $inisial = strtoupper(substr($namaUser, 0, 2));
        }

        $labelBiaya = [
            1 => ['text' => 'Rendah (< 500rb)', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            2 => ['text' => 'Sedang (500rb - 1,5jt)', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            3 => ['text' => 'Tinggi (> 1,5jt)', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
        ];
    @endphp

    <div class="flex h-screen overflow-hidden">

        @include('gugusta.partials.sidebar')

        <!-- MAIN CONTENT CONTAINER -->
        <div class="flex-1 flex flex-col overflow-y-auto">

            <!-- TOP NAVBAR -->
            <header
                class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-4 md:px-8 sticky top-0 z-10 shrink-0 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Tombol Hamburger khusus HP -->
                    <button type="button" id="openGugusSidebar" aria-label="Buka Menu"
                        class="md:hidden w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 text-slate-700 flex items-center justify-center shrink-0 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-xs sm:text-sm font-medium text-slate-600 truncate">
                        Sistem Informasi Proposal dan Tugas Akhir
                    </h1>
                </div>

                <div class="relative shrink-0">
                    <button id="profileBtn"
                        class="flex items-center gap-3 focus:outline-none hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                        <span
                            class="hidden sm:inline-block text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">{{ $namaUser }}</span>
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-xs tracking-wider shadow-sm">
                            {{ $inisial }}
                        </div>
                    </button>

                    <div id="profileDropdown"
                        class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200/80 shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ $namaUser }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ $emailUser }}</p>
                        </div>

                        <button type="button" id="btnGantiRole"
                            class="w-full text-left px-4 py-2 text-xs text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-colors flex items-center gap-2 mt-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Ganti Role
                        </button>

                        <form action="/logout" method="POST" class="block w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-4 sm:p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6">

                <!-- Banner Header -->
                <div
                    class="bg-[#0F172A] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-base font-bold">Kelola Master Bank Topik</h1>
                            <span
                                class="px-2.5 py-0.5 text-[10px] font-bold bg-blue-600/30 text-blue-300 border border-blue-500/40 rounded-lg">
                                Tersinkron dengan SPK Mahasiswa
                            </span>
                        </div>
                        <p class="text-xs text-slate-300 mt-1">
                            Data topik berstatus <strong>Aktif</strong> otomatis tampil pada form pengajuan topik &amp;
                            perhitungan SAW mahasiswa.
                        </p>
                    </div>
                    <div
                        class="text-xs font-semibold text-slate-300 bg-slate-800 px-3.5 py-2 rounded-xl border border-slate-700 self-start sm:self-auto shrink-0">
                        Total Aktif: <span
                            class="text-white font-bold">{{ $topiks->where('status', 'Aktif')->count() }}</span> /
                        {{ $topiks->count() }} Topik
                    </div>
                </div>

                @if (session('success'))
                    <div
                        class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded-xl flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="font-bold cursor-pointer">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="font-bold cursor-pointer">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl space-y-1">
                        @foreach ($errors->all() as $err)
                            <p>&bull; {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- FORM TAMBAH TOPIK (4 KOLOM) -->
                    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                        <h2 class="text-sm font-bold text-slate-800 mb-4 pb-3 border-b border-slate-100">
                            Tambah Topik Baru
                        </h2>

                        <form action="{{ route('topik.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode</label>
                                    <input type="text" name="kode_topik" value="{{ old('kode_topik') }}"
                                        placeholder="A6" required
                                        class="w-full px-3 py-2 text-xs font-bold uppercase rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya
                                        (C3)</label>
                                    <select name="estimasi_biaya" required
                                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                                        <option value="1" {{ old('estimasi_biaya') == 1 ? 'selected' : '' }}>1 -
                                            Rendah (&lt; 500rb)</option>
                                        <option value="2" {{ old('estimasi_biaya', 2) == 2 ? 'selected' : '' }}>2
                                            - Sedang (500rb - 1,5jt)</option>
                                        <option value="3" {{ old('estimasi_biaya') == 3 ? 'selected' : '' }}>3 -
                                            Tinggi (&gt; 1,5jt)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Topik</label>
                                <input type="text" name="nama_topik" value="{{ old('nama_topik') }}"
                                    placeholder="Contoh: Keamanan Siber & Jaringan" required
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Mata Kuliah Prasyarat <span class="text-[10px] font-normal text-slate-400">(1 per
                                        baris)</span>
                                </label>
                                <textarea name="matkul_prasyarat" rows="3" required
                                    placeholder="Komunikasi Data dan Jaringan&#10;Sistem Operasi&#10;Keamanan Informasi"
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">{{ old('matkul_prasyarat') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Batas Minimum Topik <span class="text-[10px] font-normal text-slate-400">(1 poin
                                        per baris)</span>
                                </label>
                                <textarea name="batas_minimum" rows="4" required
                                    placeholder="Minimal 2 skenario pengujian serangan&#10;Dokumentasi topologi & konfigurasi firewall&#10;Laporan pengujian penetrasi lengkap"
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">{{ old('batas_minimum') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">
                                    Deskripsi Singkat <span
                                        class="text-[10px] font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <textarea name="deskripsi" rows="2" placeholder="Ringkasan ruang lingkup topik..."
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">{{ old('deskripsi') }}</textarea>
                            </div>

                            <button type="submit"
                                class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-colors shadow-sm cursor-pointer">
                                + Simpan ke Bank Topik
                            </button>
                        </form>
                    </div>

                    <!-- DAFTAR TOPIK (8 KOLOM) -->
                    <div class="lg:col-span-8 space-y-4">
                        @forelse($topiks as $item)
                            @php
                                $biayaInfo = $labelBiaya[$item->estimasi_biaya ?? 2] ?? $labelBiaya[2];
                                $matkulArr = is_array($item->matkul_prasyarat) ? $item->matkul_prasyarat : [];
                                $batasArr = is_array($item->batas_minimum) ? $item->batas_minimum : [];
                            @endphp

                            <div
                                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-3.5 hover:border-slate-300 transition">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="px-3 py-1.5 bg-blue-600 text-white font-extrabold text-xs rounded-xl shadow-xs shrink-0">
                                            {{ $item->kode_topik }}
                                        </span>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-sm font-bold text-slate-800">{{ $item->nama_topik }}
                                                </h3>
                                                <span
                                                    class="px-2.5 py-0.5 text-[10px] font-bold rounded-full {{ $item->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                                    {{ $item->status }}
                                                </span>
                                                <span
                                                    class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full border {{ $biayaInfo['class'] }}">
                                                    Biaya: {{ $biayaInfo['text'] }}
                                                </span>
                                            </div>
                                            @if ($item->deskripsi)
                                                <p class="text-xs text-slate-500 mt-1">{{ $item->deskripsi }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" onclick='bukaModalEdit(@json($item))'
                                            class="px-3 py-1.5 bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 font-semibold text-xs rounded-lg transition cursor-pointer">
                                            Edit
                                        </button>

                                        <form action="{{ route('topik.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus topik {{ $item->kode_topik }} - {{ $item->nama_topik }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold text-xs rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div
                                    class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-100 text-xs">
                                    <!-- Matkul Prasyarat -->
                                    <div class="bg-slate-50/80 p-3 rounded-xl border border-slate-200/60">
                                        <span class="text-[11px] font-bold text-slate-700 block mb-1.5">
                                            Mata Kuliah Prasyarat ({{ count($matkulArr) }}):
                                        </span>
                                        @if (count($matkulArr) > 0)
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($matkulArr as $mk)
                                                    <span
                                                        class="px-2 py-0.5 bg-white border border-slate-200 rounded-md text-[11px] text-slate-600 font-medium">
                                                        {{ $mk }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Belum diatur</span>
                                        @endif
                                    </div>

                                    <!-- Batas Minimum -->
                                    <div class="bg-slate-50/80 p-3 rounded-xl border border-slate-200/60">
                                        <span class="text-[11px] font-bold text-slate-700 block mb-1.5">
                                            Batas Minimum Topik ({{ count($batasArr) }} Syarat):
                                        </span>
                                        @if (count($batasArr) > 0)
                                            <ul class="list-disc list-inside text-[11px] text-slate-600 space-y-0.5">
                                                @foreach ($batasArr as $bm)
                                                    <li class="truncate" title="{{ $bm }}">
                                                        {{ $bm }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Belum diatur</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-400 text-xs">
                                Belum ada data topik di Bank Topik. Silakan tambahkan melalui formulir di samping.
                            </div>
                        @endforelse
                    </div>

                </div>
            </main>
        </div>
    </div>

    <!-- MODAL EDIT TOPIK -->
    <div id="modalEditTopik"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div
            class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800">Edit Master Topik</h3>
                <button type="button" onclick="tutupModalEdit()"
                    class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
            </div>

            <form id="formEditTopik" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Topik</label>
                        <input type="text" name="kode_topik" id="edit_kode_topik" required
                            class="w-full px-3 py-2 text-xs font-bold uppercase rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Biaya (C3)</label>
                        <select name="estimasi_biaya" id="edit_estimasi_biaya" required
                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                            <option value="1">1 - Rendah (&lt; 500rb)</option>
                            <option value="2">2 - Sedang (500rb - 1,5jt)</option>
                            <option value="3">3 - Tinggi (&gt; 1,5jt)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" id="edit_status" required
                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500 bg-white">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Topik</label>
                    <input type="text" name="nama_topik" id="edit_nama_topik" required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Mata Kuliah Prasyarat <span class="text-[10px] font-normal text-slate-400">(1 per baris)</span>
                    </label>
                    <textarea name="matkul_prasyarat" id="edit_matkul_prasyarat" rows="3" required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Batas Minimum Topik <span class="text-[10px] font-normal text-slate-400">(1 poin per
                            baris)</span>
                    </label>
                    <textarea name="batas_minimum" id="edit_batas_minimum" rows="4" required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="2"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="tutupModalEdit()"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-modal-role aktif="gugus_ta" />

    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                profileDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (event) => {
                if (!profileDropdown.contains(event.target) && !profileDropdown.classList.contains('hidden')) {
                    profileDropdown.classList.add('hidden');
                }
            });
        }

        const btnGantiRole = document.getElementById('btnGantiRole');
        const modalRole = document.getElementById('modalRole');
        const closeModalRole = document.getElementById('closeModalRole');
        const modalOverlay = document.getElementById('modalOverlay');

        if (btnGantiRole && modalRole) {
            btnGantiRole.addEventListener('click', () => {
                profileDropdown.classList.add('hidden');
                modalRole.classList.remove('hidden');
            });
        }

        const tutupModalRole = () => modalRole && modalRole.classList.add('hidden');
        if (closeModalRole) closeModalRole.addEventListener('click', tutupModalRole);
        if (modalOverlay) modalOverlay.addEventListener('click', tutupModalRole);

        // Modal Edit Topik
        function bukaModalEdit(item) {
            const form = document.getElementById('formEditTopik');
            form.action = `/gugus-ta/bank-topik/${item.id}`;

            document.getElementById('edit_kode_topik').value = item.kode_topik || '';
            document.getElementById('edit_nama_topik').value = item.nama_topik || '';
            document.getElementById('edit_estimasi_biaya').value = item.estimasi_biaya || 2;
            document.getElementById('edit_status').value = item.status || 'Aktif';
            document.getElementById('edit_deskripsi').value = item.deskripsi || '';

            const matkul = Array.isArray(item.matkul_prasyarat) ? item.matkul_prasyarat.join('\n') : '';
            const batas = Array.isArray(item.batas_minimum) ? item.batas_minimum.join('\n') : '';

            document.getElementById('edit_matkul_prasyarat').value = matkul;
            document.getElementById('edit_batas_minimum').value = batas;

            document.getElementById('modalEditTopik').classList.remove('hidden');
        }

        function tutupModalEdit() {
            document.getElementById('modalEditTopik').classList.add('hidden');
        }
    </script>

</body>

</html>
