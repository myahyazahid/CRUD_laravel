{{--
    Partial form mata kuliah
    Dipakai oleh: create.blade.php dan edit.blade.php
    Variabel wajib  : $dosens
    Variabel opsional: $mata_kuliah (ada saat edit)
--}}

{{-- Error Validasi --}}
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

    {{-- Kode MK & Nama MK --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kode MK <span class="text-red-500">*</span>
                <span class="text-gray-400 font-normal">(contoh: TIF101)</span>
            </label>
            <input type="text" name="kode_mk"
                value="{{ old('kode_mk', $mata_kuliah->kode_mk ?? '') }}"
                required maxlength="10"
                placeholder="TIF101"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none uppercase">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nama Mata Kuliah <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama_mk"
                value="{{ old('nama_mk', $mata_kuliah->nama_mk ?? '') }}"
                required maxlength="100"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
        </div>
    </div>

    {{-- Dosen Pengampu --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Dosen Pengampu <span class="text-red-500">*</span>
        </label>
        <select name="dosen_id" required
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
            <option value="">-- Pilih Dosen --</option>
            @foreach ($dosens as $d)
            <option value="{{ $d->id }}"
                {{ old('dosen_id', $mata_kuliah->dosen_id ?? '') == $d->id ? 'selected' : '' }}>
                {{ $d->nama }} — {{ $d->nidn }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Prodi & Semester --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Program Studi <span class="text-red-500">*</span>
            </label>
            <select name="prodi" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <option value="">-- Pilih Prodi --</option>
                @foreach (['Informatika', 'Sistem Informasi', 'Sains Data', 'Bisnis Digital'] as $prodi)
                <option value="{{ $prodi }}"
                    {{ old('prodi', $mata_kuliah->prodi ?? '') === $prodi ? 'selected' : '' }}>
                    {{ $prodi }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Semester <span class="text-red-500">*</span>
            </label>
            <select name="semester" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <option value="">-- Pilih Semester --</option>
                @for ($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}"
                    {{ old('semester', $mata_kuliah->semester ?? '') == $i ? 'selected' : '' }}>
                    Semester {{ $i }}
                </option>
                @endfor
            </select>
        </div>
    </div>

    {{-- SKS & Jenis --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                SKS <span class="text-red-500">*</span>
            </label>
            <select name="sks" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <option value="">-- Pilih SKS --</option>
                @for ($i = 1; $i <= 6; $i++)
                <option value="{{ $i }}"
                    {{ old('sks', $mata_kuliah->sks ?? '') == $i ? 'selected' : '' }}>
                    {{ $i }} SKS
                </option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jenis <span class="text-red-500">*</span>
            </label>
            <select name="jenis" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <option value="">-- Pilih Jenis --</option>
                @foreach (['Teori', 'Praktikum', 'Teori & Praktikum'] as $jenis)
                <option value="{{ $jenis }}"
                    {{ old('jenis', $mata_kuliah->jenis ?? '') === $jenis ? 'selected' : '' }}>
                    {{ $jenis }}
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
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <option value="aktif"      {{ old('status', $mata_kuliah->status ?? 'aktif') === 'aktif'      ? 'selected' : '' }}>Aktif</option>
                <option value="tidak_aktif" {{ old('status', $mata_kuliah->status ?? '') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
    </div>

</div>