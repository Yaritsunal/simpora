
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Orang Tua
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between mb-5">
                    <h3 class="text-lg font-bold">
                        Daftar Orang Tua
                    </h3>

                    <a href="{{ route('orang-tua.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        + Tambah Orang Tua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-3">No</th>
                                <th class="border p-3">Nama</th>
                                <th class="border p-3">Akun</th>
                                <th class="border p-3">No HP</th>
                                <th class="border p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($orangTuas as $ortu)
                                <tr>
                                    <td class="border p-3">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $ortu->nama }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $ortu->user->name ?? '-' }}
                                    </td>
                                    <td class="border p-3">
                                        {{ $ortu->no_hp ?? '-' }}
                                    </td>
                                    <td class="border p-3">
                                        <a href="{{ route('orang-tua.edit', $ortu->id) }}"
                                           class="text-blue-600">
                                            Edit
                                        </a>

                                        <form action="{{ route('orang-tua.destroy', $ortu->id) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Hapus data ini?')"
                                                class="text-red-600 ml-2">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center p-4">
                                        Belum ada data orang tua.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    <a href="{{ route('dashboard') }}"
                       class="text-gray-600">
                        ← Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
