
<div class="space-y-4">

    <div>
        <label class="block mb-1">Akun Mahasiswa</label>
        <select name="user_id" class="w-full rounded border-gray-300" required>
            <option value="">-- Pilih Akun --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id', $mahasiswa->user_id ?? '') == $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        @error('user_id')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1">Orang Tua</label>
        <select name="orang_tua_id" class="w-full rounded border-gray-300">
            <option value="">-- Belum dihubungkan --</option>
            @foreach($orangTuas as $ortu)
                <option value="{{ $ortu->id }}"
                    @selected(old('orang_tua_id', $mahasiswa->orang_tua_id ?? '') == $ortu->id)>
                    {{ $ortu->nama }}
                </option>
            @endforeach
        </select>
        @error('orang_tua_id')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1">NIM</label>
        <input type="text" name="nim"
            value="{{ old('nim', $mahasiswa->nim ?? '') }}"
            class="w-full rounded border-gray-300" required>
        @error('nim')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1">Program Studi</label>
        <input type="text" name="program_studi"
            value="{{ old('program_studi', $mahasiswa->program_studi ?? '') }}"
            class="w-full rounded border-gray-300" required>
        @error('program_studi')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1">Angkatan</label>
        <input type="text" name="angkatan"
            value="{{ old('angkatan', $mahasiswa->angkatan ?? '') }}"
            class="w-full rounded border-gray-300" required>
        @error('angkatan')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1">Semester</label>
        <input type="number" name="semester"
            value="{{ old('semester', $mahasiswa->semester ?? '') }}"
            min="1" max="14"
            class="w-full rounded border-gray-300">
        @error('semester')
            <p class="text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tombol -->
    <div class="flex items-center justify-between pt-2">
        <a href="{{ route('mahasiswa.index') }}"
            class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">
            Kembali
        </a>

        <button type="submit"
            class="px-4 py-2 text-smtext-gray-600 hover:text-gray-900">
            Simpan
        </button>
    </div>

</div>
