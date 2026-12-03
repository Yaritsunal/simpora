
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('mahasiswa.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                + Tambah Mahasiswa
            </a>

            <div class="bg-white mt-5 p-5 rounded shadow overflow-x-auto">
                <table class="w-full text-left border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Nama</th>
                            <th class="p-3">NIM</th>
                            <th class="p-3">Program Studi</th>
                            <th class="p-3">Angkatan</th>
                            <th class="p-3">Semester</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mahasiswas as $m)
                            <tr class="border-t">
                                <td class="p-3">{{ $loop->iteration }}</td>
                                <td class="p-3">{{ $m->user->name ?? '-' }}</td>
                                <td class="p-3">{{ $m->nim }}</td>
                                <td class="p-3">{{ $m->program_studi }}</td>
                                <td class="p-3">{{ $m->angkatan }}</td>
                                <td class="p-3">{{ $m->semester ?? '-' }}</td>
                                <td class="p-3">
                                    <a href="{{ route('mahasiswa.edit', $m->id) }}"
                                       class="text-blue-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('mahasiswa.destroy', $m->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600 ml-2">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
