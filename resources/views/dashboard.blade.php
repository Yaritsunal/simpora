
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-gray-800">
                Dashboard SIMPORA
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Sistem Informasi Monitoring dan Komunikasi Orang Tua Mahasiswa
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Sambutan --}}
            <div class="bg-gradient-to-r from-blue-800 to-blue-600 rounded-2xl p-6 text-white shadow-md mb-7">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">
                            Selamat datang kembali,
                        </p>
                        <h1 class="text-2xl font-bold mt-1">
                            Halo, {{ Auth::user()->name }}!
                        </h1>
                        <p class="text-blue-100 text-sm mt-2">
                            Selamat beraktivitas di sistem SIMPORA.
                        </p>
                    </div>

                    <div class="hidden sm:flex bg-white/20 p-4 rounded-xl">
                        <svg class="w-12 h-12" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 16.5M12 14l-6.16-3.422A12.083 12.083 0 003 16.5M12 14v7"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="mb-7">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Ringkasan Data
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    {{-- Mahasiswa --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">
                                    Total Mahasiswa
                                </p>
                                <h3 class="text-3xl font-bold text-blue-700 mt-2">
                                    {{ \App\Models\Mahasiswa::count() }}
                                </h3>
                            </div>
                            <div class="bg-blue-50 text-blue-600 p-3 rounded-xl">
                                <svg class="w-7 h-7" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 16.5M12 14l-6.16-3.422A12.083 12.083 0 003 16.5M12 14v7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="border-t mt-4 pt-3">
                            <a href="{{ route('mahasiswa.index') }}"
                               class="text-blue-600 text-sm font-semibold hover:underline">
                                Lihat Data Mahasiswa →
                            </a>
                        </div>
                    </div>

                    {{-- Orang Tua --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">
                                    Total Orang Tua
                                </p>
                                <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                                    {{ \App\Models\OrangTua::count() }}
                                </h3>
                            </div>
                            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl">
                                <svg class="w-7 h-7" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="border-t mt-4 pt-3">
                            <span class="text-emerald-600 text-sm font-semibold">
                                Data orang tua terdaftar
                            </span>
                        </div>
                    </div>

                    {{-- Dosen --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">
                                    Total Dosen
                                </p>
                                <h3 class="text-3xl font-bold text-purple-600 mt-2">
                                    {{ \App\Models\Dosen::count() }}
                                </h3>
                            </div>
                            <div class="bg-purple-50 text-purple-600 p-3 rounded-xl">
                                <svg class="w-7 h-7" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0121 16.5M12 14l-6.16-3.422A12.083 12.083 0 003 16.5M12 14v7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="border-t mt-4 pt-3">
                            <span class="text-purple-600 text-sm font-semibold">
                                Data dosen terdaftar
                            </span>
                        </div>
                    </div>

                    {{-- Mata Kuliah --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">
                                    Mata Kuliah
                                </p>
                                <h3 class="text-3xl font-bold text-orange-600 mt-2">
                                    {{ \App\Models\MataKuliah::count() }}
                                </h3>
                            </div>
                            <div class="bg-orange-50 text-orange-600 p-3 rounded-xl">
                                <svg class="w-7 h-7" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                        <div class="border-t mt-4 pt-3">
                            <span class="text-orange-600 text-sm font-semibold">
                                Data mata kuliah
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Menu Utama --}}
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Menu Utama
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <a href="{{ route('mahasiswa.index') }}"
                       class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition">
                        <div class="bg-blue-50 text-blue-600 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                            <span class="text-2xl">🎓</span>
                        </div>
                        <h4 class="font-bold text-gray-800">
                            Data Mahasiswa
                        </h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Kelola informasi dan data mahasiswa.
                        </p>
                    </a>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                        <div class="bg-emerald-50 text-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                            <span class="text-2xl">👨‍👩‍👧</span>
                        </div>
                        <h4 class="font-bold text-gray-800">
                            Data Orang Tua
                        </h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Kelola akun, nama, dan nomor telepon orang tua mahasiswa.
                        </p>
                        <p class="text-xs text-emerald-600 mt-3 font-semibold">
                            Menu pengelolaan sedang disiapkan
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                        <div class="bg-purple-50 text-purple-600 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                            <span class="text-2xl">📊</span>
                        </div>
                        <h4 class="font-bold text-gray-800">
                            Monitoring Akademik
                        </h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Informasi nilai dan kehadiran mahasiswa.
                        </p>
                    </div>

                </div>
            </div>

            <div class="text-center text-gray-400 text-sm mt-10">
                © {{ date('Y') }} SIMPORA — Sistem Informasi Monitoring dan Komunikasi Orang Tua Mahasiswa
            </div>

        </div>
    </div>
</x-app-layout>
