@php
    $isEdit = $facility->exists;
    $initialImage = old('image_path', $facility->image_path ?? '');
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
        <span class="font-label text-label-md text-light-on-surface">Nama Fasilitas <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $facility->name) }}" maxlength="150" required
            placeholder="Contoh: Sentra HKI"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <div class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <label class="flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-md text-light-on-surface">URL Gambar (opsional)</span>
            <input type="text" name="image_path" x-model="imageUrl" maxlength="255"
                placeholder="https://example.com/gambar.jpg atau images/fasilitas.jpg"
                class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
        </label>
        <p class="font-body text-label-sm text-light-on-surface-variant">Gunakan URL http(s):// agar tampil di Vercel, atau path lokal <code>images/...</code></p>
    </div>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi <span class="text-light-error">*</span></span>
        <textarea name="description" rows="5" required placeholder="Jelaskan fungsi dan layanan fasilitas..."
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">{{ old('description', $facility->description) }}</textarea>
    </label>

    <div x-show="imageUrl && (imageUrl.startsWith('http://') || imageUrl.startsWith('https://') || imageUrl.startsWith('images/') || imageUrl.startsWith('/images/'))" x-cloak class="sm:col-span-2 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-xs">
        <img :src="imageUrl.startsWith('http') || imageUrl.startsWith('/') ? imageUrl : '/' + imageUrl" alt="Pratinjau gambar fasilitas" class="w-full h-36 object-cover">
    </div>
</div>

<footer class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md mt-gutter-lg border-t border-light-outline-variant">
    <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
    </button>
</footer>
