@props(['aktif' => 'dosen'])

@php
    $userLogin = Auth::user();
    $hakAkses = $userLogin->keahlian ?? 'Dosen Pembimbing';
    $bisaGugusTa =
        in_array($userLogin->role ?? '', ['admin', 'gugus_ta']) || $hakAkses === 'Dosen Pembimbing & Gugus TA';
    $bisaKoorprodi =
        in_array($userLogin->role ?? '', ['koorprodi', 'kaprodi']) || $hakAkses === 'Dosen Pembimbing & Koorprodi';
@endphp

<!-- MODAL GANTI ROLE -->
<div id="modalRole" class="hidden fixed inset-0 z-[100] flex items-center justify-center">
    <div id="modalOverlay" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm cursor-pointer transition-opacity">
    </div>

    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-slate-900">Pilih Hak Akses</h3>
            <button type="button" id="closeModalRole"
                class="text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <div class="space-y-3">
            <!-- 1. Admin Gugus TA (Hanya muncul jika punya akses Gugus TA) -->
            @if ($bisaGugusTa)
                @if ($aktif === 'gugus_ta')
                    <div
                        class="w-full flex items-center justify-between p-3 rounded-xl border-2 border-blue-500 bg-blue-50 text-left cursor-default">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                AG</div>
                            <div>
                                <div class="text-sm font-semibold text-blue-900">Admin Gugus TA</div>
                                <div class="text-[10px] font-medium text-blue-600 uppercase tracking-wider">Sedang Aktif
                                </div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                @else
                    <a href="{{ route('gugusta.dashboard') }}"
                        class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-left transition-all group">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 group-hover:bg-slate-200 group-hover:text-slate-700 flex items-center justify-center font-bold text-xs transition-colors">
                                AG</div>
                            <div>
                                <div class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Admin Gugus
                                    TA</div>
                                <div class="text-[10px] text-slate-400">Kelola Topik & Ploting TA</div>
                            </div>
                        </div>
                    </a>
                @endif
            @endif

            <!-- 2. Dosen Pembimbing (Semua dosen punya akses ini) -->
            @if ($aktif === 'dosen')
                <div
                    class="w-full flex items-center justify-between p-3 rounded-xl border-2 border-blue-500 bg-blue-50 text-left cursor-default">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            DP</div>
                        <div>
                            <div class="text-sm font-semibold text-blue-900">Dosen Pembimbing</div>
                            <div class="text-[10px] font-medium text-blue-600 uppercase tracking-wider">Sedang Aktif
                            </div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            @else
                <a href="{{ route('dosen.dashboard') }}"
                    class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-left transition-all group">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 group-hover:bg-slate-200 group-hover:text-slate-700 flex items-center justify-center font-bold text-xs transition-colors">
                            DP</div>
                        <div>
                            <div class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Dosen Pembimbing
                            </div>
                            <div class="text-[10px] text-slate-400">Akses Bimbingan Mahasiswa</div>
                        </div>
                    </div>
                </a>
            @endif

            <!-- 3. Koordinator Prodi (Hanya muncul jika punya akses Koorprodi) -->
            @if ($bisaKoorprodi)
                @if ($aktif === 'koorprodi')
                    <div
                        class="w-full flex items-center justify-between p-3 rounded-xl border-2 border-blue-500 bg-blue-50 text-left cursor-default">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                KP</div>
                            <div>
                                <div class="text-sm font-semibold text-blue-900">Koordinator Prodi</div>
                                <div class="text-[10px] font-medium text-blue-600 uppercase tracking-wider">Sedang Aktif
                                </div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                @else
                    <a href="{{ route('koorprodi.dashboard') }}"
                        class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-left transition-all group">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 group-hover:bg-slate-200 group-hover:text-slate-700 flex items-center justify-center font-bold text-xs transition-colors">
                                KP</div>
                            <div>
                                <div class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Koordinator
                                    Prodi</div>
                                <div class="text-[10px] text-slate-400">Akses Penuh Akademik</div>
                            </div>
                        </div>
                    </a>
                @endif
            @endif
        </div>
    </div>
</div>
