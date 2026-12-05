@php
    $isEdit = isset($biodata) && $biodata;
    $inputClass = 'block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10';
    $errorBorder = 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/10';
    $normalBorder = 'border-slate-200';
@endphp

<form method="POST" action="{{ $isEdit ? route('biodata.update', $biodata) : route('biodata.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">01</span>
            <div>
                <h2 class="text-sm font-bold text-slate-900">Identitas Akademik</h2>
                <p class="mt-0.5 text-xs text-slate-500">Informasi utama mahasiswa pada portal.</p>
            </div>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div>
                <label for="nim" class="mb-1.5 block text-sm font-semibold text-slate-700">NIM <span class="text-rose-500">*</span></label>
                <input id="nim" name="nim" type="text" value="{{ old('nim', $isEdit ? $biodata->nim : '') }}" maxlength="20" required autocomplete="off" placeholder="Contoh: 2210101001" class="{{ $inputClass }} @error('nim') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">
                @error('nim')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="program_studi" class="mb-1.5 block text-sm font-semibold text-slate-700">Program Studi <span class="text-rose-500">*</span></label>
                <select id="program_studi" name="program_studi" required class="{{ $inputClass }} @error('program_studi') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">
                    <option value="" disabled @selected(old('program_studi', $isEdit ? $biodata->program_studi : '') === '')>Pilih program studi</option>
                    @foreach (\App\Models\Biodata::PROGRAM_STUDI_OPTIONS as $value => $label)
                        <option value="{{ $value }}" @selected(old('program_studi', $isEdit ? $biodata->program_studi : '') === $value)>{{ $label }} ({{ $value }})</option>
                    @endforeach
                </select>
                @error('program_studi')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="nama_lengkap" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap', $isEdit ? $biodata->nama_lengkap : '') }}" maxlength="100" required autocomplete="name" placeholder="Masukkan nama lengkap" class="{{ $inputClass }} @error('nama_lengkap') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">
                @error('nama_lengkap')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-indigo-50 text-sm font-bold text-indigo-700">02</span>
            <div>
                <h2 class="text-sm font-bold text-slate-900">Data Pribadi</h2>
                <p class="mt-0.5 text-xs text-slate-500">Data kontak dan informasi personal mahasiswa.</p>
            </div>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div class="sm:col-span-2">
                <span class="mb-2 block text-sm font-semibold text-slate-700">Jenis Kelamin <span class="text-rose-500">*</span></span>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (\App\Models\Biodata::JENIS_KELAMIN_OPTIONS as $value => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/70 @error('jenis_kelamin') border-rose-300 @else border-slate-200 @enderror hover:border-blue-300">
                            <input type="radio" name="jenis_kelamin" value="{{ $value }}" @checked(old('jenis_kelamin', $isEdit ? $biodata->jenis_kelamin : '') === $value) required class="size-4 border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('jenis_kelamin')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_lahir" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Lahir <span class="text-rose-500">*</span></label>
                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $isEdit ? $biodata->tanggal_lahir->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}" required class="{{ $inputClass }} @error('tanggal_lahir') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">
                @error('tanggal_lahir')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-slate-700">No. HP / WhatsApp <span class="text-rose-500">*</span></label>
                <input id="no_hp" name="no_hp" type="tel" inputmode="numeric" value="{{ old('no_hp', $isEdit ? $biodata->no_hp : '') }}" maxlength="15" required autocomplete="tel" placeholder="Contoh: 081234567890" class="{{ $inputClass }} @error('no_hp') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">
                <p class="mt-1.5 text-[11px] text-slate-400">Hanya angka, 10 sampai 15 digit.</p>
                @error('no_hp')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="alamat" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea id="alamat" name="alamat" rows="4" required autocomplete="street-address" placeholder="Tulis alamat domisili lengkap" class="{{ $inputClass }} resize-y @error('alamat') {{ $errorBorder }} @else {{ $normalBorder }} @enderror">{{ old('alamat', $isEdit ? $biodata->alamat : '') }}</textarea>
                @error('alamat')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-50 text-sm font-bold text-violet-700">03</span>
            <div>
                <h2 class="text-sm font-bold text-slate-900">Foto Profil</h2>
                <p class="mt-0.5 text-xs text-slate-500">Opsional. Gunakan foto formal dengan pencahayaan yang baik.</p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="relative size-24 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                    @if ($isEdit && $biodata->foto)
                        <img data-photo-preview src="{{ Storage::disk('public')->url($biodata->foto) }}" alt="Foto profil {{ $biodata->nama_lengkap }}" class="size-full object-cover">
                    @else
                        <span data-photo-placeholder class="grid size-full place-items-center bg-gradient-to-br from-slate-800 to-slate-950 text-xl font-bold text-white">
                            {{ $isEdit ? $biodata->inisial() : 'FOTO' }}
                        </span>
                        <img data-photo-preview src="" alt="Pratinjau foto profil" class="hidden size-full object-cover">
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <label for="foto" class="mb-1.5 block text-sm font-semibold text-slate-700">Pilih Foto Profil</label>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-photo-input class="block w-full cursor-pointer rounded-2xl border border-slate-200 bg-white text-sm text-slate-600 file:mr-4 file:rounded-l-2xl file:border-0 file:bg-slate-900 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800 @error('foto') border-rose-400 @enderror">
                    <p class="mt-2 text-[11px] leading-5 text-slate-400">Format jpg, jpeg, atau png. Ukuran maksimal 2 MB.</p>
                    @error('foto')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse items-stretch justify-end gap-3 sm:flex-row sm:items-center">
        <a href="{{ $isEdit ? route('biodata.show', $biodata) : route('biodata.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:from-blue-700 hover:to-indigo-700">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Biodata' }}
        </button>
    </div>
</form>
