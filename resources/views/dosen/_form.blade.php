{{--
    Partial form dosen
    Dipakai oleh: create.blade.php dan edit.blade.php
    Variabel opsional: $dosen (ada saat edit, tidak ada saat create)
--}}

{{-- Tampilkan error validasi --}}
@if ($errors->any())
<div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded">
    <p class="font-semibold text-red-700 mb-2">Terdapat kesalahan:</p>
    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="space-y-5">

    {{-- NIDN & Nama --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                NIDN <span class="text-red-500">*</span>
                <span class="text-gray-400 font-normal">(15 digit)</span>
            </label>
            <input type="text" name="nidn"
                value="{{ old('nidn', $dosen->nidn ?? '') }}"
                required maxlength="15" pattern="\d{15}"
                placeholder="contoh: 198501012010011001"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama"
                value="{{ old('nama', $dosen->nama ?? '') }}"
                required maxlength="100"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
    </div>

    {{-- Email & No HP --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email <span class="text-red-500">*</span>
            </label>
            <input type="email" name="email"
                value="{{ old('email', $dosen->email ?? '') }}"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
            <input type="text" name="no_hp"
                value="{{ old('no_hp', $dosen->no_hp ?? '') }}"
                maxlength="15"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
    </div>

    {{-- Jenis Kelamin & Pendidikan Terakhir --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jenis Kelamin <span class="text-red-500">*</span>
            </label>
            <select name="jenis_kelamin" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">-- Pilih --</option>
                <option value="L" {{ old('jenis_kelamin', $dosen->jenis_kelamin ?? '') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $dosen->jenis_kelamin ?? '') === 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Pendidikan Terakhir <span class="text-red-500">*</span>
            </label>
            <select name="pendidikan_terakhir" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">-- Pilih --</option>
                <option value="S1" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir ?? '') === 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir ?? '') === 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir ?? '') === 'S3' ? 'selected' : '' }}>S3</option>
            </select>
        </div>
    </div>

    {{-- Jabatan Fungsional & Prodi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jabatan Fungsional <span class="text-red-500">*</span>
            </label>
            <select name="jabatan_fungsional" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">-- Pilih --</option>
                @foreach (['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Profesor'] as $jabatan)
                <option value="{{ $jabatan }}"
                    {{ old('jabatan_fungsional', $dosen->jabatan_fungsional ?? '') === $jabatan ? 'selected' : '' }}>
                    {{ $jabatan }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Program Studi <span class="text-red-500">*</span>
            </label>
            <select name="prodi" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">-- Pilih Prodi --</option>
                @foreach (['Informatika', 'Sistem Informasi', 'Sains Data', 'Bisnis Digital'] as $prodi)
                <option value="{{ $prodi }}"
                    {{ old('prodi', $dosen->prodi ?? '') === $prodi ? 'selected' : '' }}>
                    {{ $prodi }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Status --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Status <span class="text-red-500">*</span>
            </label>
            <select name="status" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="aktif"       {{ old('status', $dosen->status ?? 'aktif') === 'aktif'       ? 'selected' : '' }}>Aktif</option>
                <option value="tidak_aktif" {{ old('status', $dosen->status ?? '')      === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
    </div>

    {{-- Foto --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>

        {{-- Preview foto saat edit --}}
        @isset($dosen)
        @if ($dosen->foto)
        <div class="mb-2">
            <img src="{{ $dosen->foto_url }}" alt="{{ $dosen->nama }}"
                class="w-20 h-20 rounded-full object-cover ring-2 ring-green-400">
            <p class="text-xs text-gray-400 mt-1">Foto saat ini. Upload baru untuk mengganti.</p>
        </div>
        @endif
        @endisset

        <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg"
            class="w-full px-3 py-2 border border-gray-300 rounded-md">
        <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG · Maksimal 2 MB</p>
    </div>

</div>