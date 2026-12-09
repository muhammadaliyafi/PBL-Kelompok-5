<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Verifikasi Akun - SIPETA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

        <!-- Header -->
        <div class="bg-[#0f172a] px-6 py-5 text-white flex items-center justify-between">
            <div>
                <h1 class="text-lg font-extrabold tracking-wide">SIPETA POLITALA</h1>
                <p class="text-xs text-slate-300 mt-0.5">Sistem Informasi Proposal &amp; Tugas Akhir</p>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold">
                Mahasiswa
            </span>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-5">

            <!-- Identitas Mahasiswa -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Mahasiswa</span>
                    <span class="font-bold text-slate-800">{{ $user->nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">NIM</span>
                    <span class="font-mono font-bold text-slate-800">{{ $user->nim ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Email</span>
                    <span class="text-slate-700">{{ $user->email }}</span>
                </div>
            </div>

            @if ($user->status_verifikasi === 'pending')
                <!-- KONDISI 1: MENUNGGU VERIFIKASI GUGUS TA -->
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 space-y-2">
                    <div class="flex items-center gap-2.5 text-amber-800 font-bold text-sm">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Menunggu Verifikasi Gugus TA</span>
                    </div>
                    <p class="text-xs text-amber-900/90 leading-relaxed">
                        NIM Anda lolos pengecekan tahun angkatan awal. Saat ini akun Anda sedang diperiksa oleh
                        <strong>Admin Gugus TA</strong> untuk memastikan kelayakan minimal 4 semester aktif.
                    </p>
                    <p class="text-[11px] text-amber-700 pt-1">
                        Silakan refresh halaman ini secara berkala atau hubungi Gugus TA Program Studi.
                    </p>
                </div>
            @elseif ($user->status_verifikasi === 'rejected')
                <!-- KONDISI 2: DITOLAK GUGUS TA -->
                <div class="rounded-xl bg-red-50 border border-red-200 p-4 space-y-2">
                    <div class="flex items-center gap-2.5 text-red-800 font-bold text-sm">
                        <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pengajuan Akses Ditolak</span>
                    </div>
                    <p class="text-xs text-red-900/90 leading-relaxed">
                        Maaf, akun Anda belum memenuhi syarat untuk mengajukan Tugas Akhir pada periode ini.
                    </p>
                    @if (!empty($user->catatan_verifikasi))
                        <div class="mt-2 p-2.5 rounded-lg bg-white border border-red-200 text-xs text-red-800">
                            <strong>Catatan Gugus TA:</strong><br>
                            {{ $user->catatan_verifikasi }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('mahasiswa.status-verifikasi') }}"
                    class="flex-1 text-center py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                    Cek Status Lagi
                </a>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                        class="py-2.5 px-4 rounded-xl border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>

</html>
