@php
    $isEdit = $innovation->exists;
    $initialImage = old('image_path', $innovation->image_path ?? '');
@endphp

@if ($errors->any())
    <div role="alert" class="bg-light-error-container text-light-on-error-container rounded-md px-gutter-md py-3 flex items-start gap-gutter-sm mb-gutter-md">
        <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">error</span>
        <div class="flex flex-col gap-1">
            <p class="font-label text-label-md">Periksa kembali data yang Anda masukkan:</p>
            <ul class="list-disc pl-5 font-body text-body-md">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" x-data="{ imageUrl: @js($initialImage) }">
    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Judul Inovasi <span class="text-light-error">*</span></span>
        <input
            type="text"
            name="title"
            value="{{ old('title', $innovation->title) }}"
            maxlength="200"
            required
            placeholder="Contoh: Bioplastik Berbasis Limbah Kulit Singkong"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >
    </label>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Slug URL (opsional)</span>
        <input
            type="text"
            name="slug"
            value="{{ old('slug', $innovation->slug) }}"
            maxlength="220"
            placeholder="Otomatis dibuat dari judul jika dikosongkan"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >
    </label>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Inventor <span class="text-light-error">*</span></span>
        <input
            type="text"
            name="inventor"
            value="{{ old('inventor', $innovation->inventor) }}"
            maxlength="150"
            required
            placeholder="Contoh: Dr. Eng. Ratna Sari Dewi, M.T."
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Jenis HKI <span class="text-light-error">*</span></span>
        <select name="ip_type" required class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @foreach ($ipTypes as $type)
                <option value="{{ $type }}" @selected(old('ip_type', $innovation->ip_type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Status HKI <span class="text-light-error">*</span></span>
        <select name="status" required class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}" @selected(old('status', $innovation->status) === $statusOption)>{{ $statusOption }}</option>
            @endforeach
        </select>
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Nomor Pendaftaran (opsional)</span>
        <input
            type="text"
            name="registration_number"
            value="{{ old('registration_number', $innovation->registration_number) }}"
            maxlength="100"
            placeholder="Contoh: P00202500412"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Pengajuan (opsional)</span>
        <input
            type="date"
            name="submission_date"
            value="{{ old('submission_date', $innovation->submission_date?->format('Y-m-d')) }}"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >
    </label>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Ringkasan <span class="text-light-error">*</span></span>
        <textarea
            name="summary"
            rows="5"
            required
            placeholder="Jelaskan latar belakang, keunggulan teknologi, dan potensi penerapan inovasi. Pisahkan paragraf dengan satu baris kosong."
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
        >{{ old('summary', $innovation->summary) }}</textarea>
    </label>

    <div class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <label class="flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-md text-light-on-surface">URL Gambar (opsional)</span>
            <input
                type="text"
                name="image_path"
                x-model="imageUrl"
                maxlength="255"
                placeholder="https://example.com/gambar-inovasi.jpg atau images/inno_bioplastic.jpg"
                class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
            >
        </label>
        <p class="font-body text-label-sm text-light-on-surface-variant">
            Gunakan URL gambar eksternal (https://) agar tetap tampil di Vercel, atau path lokal seperti <code>images/inno_bioplastic.jpg</code>.
        </p>

        <div x-show="imageUrl && (imageUrl.startsWith('http://') || imageUrl.startsWith('https://') || imageUrl.startsWith('images/') || imageUrl.startsWith('/images/'))" x-cloak class="mt-2 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-xs">
            <img :src="imageUrl.startsWith('http') || imageUrl.startsWith('/') ? imageUrl : '/' + imageUrl" alt="Pratinjau gambar inovasi" class="w-full h-36 object-cover">
        </div>
    </div>
</div>

<footer class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md mt-gutter-lg border-t border-light-outline-variant">
    <a href="{{ route('admin.innovations.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">
        Batal
    </a>
    <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Inovasi' }}
    </button>
</footer>
