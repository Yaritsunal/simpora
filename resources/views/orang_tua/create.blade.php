
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Data Orang Tua
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('orang-tua.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-2">Akun Pengguna</label>
                        <select name="user_id" class="w-full border-gray-300 rounded-md">
                            <option value="">-- Pilih Akun --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Nama Orang Tua</label>
                        <input type="text" name="nama"
                            value="{{ old('nama') }}"
                            class="w-full border-gray-300 rounded-md">
                        @error('nama')
                            <p class="text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2">Nomor HP</label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp') }}"
                            class="w-full border-gray-300 rounded-md">
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('dashboard') }}"
                            class="px-4 py-2 bg-gray-300 rounded">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
