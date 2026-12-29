@php
    $isEdit = $news->exists;
    $initialImage = old('image_path', $news->image_path ?? '');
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
        <span class="font-label text-label-md text-light-on-surface">Judul Berita <span class="text-light-error">*</span></span>
        <input type="text" name="title" value="{{ old('title', $news->title) }}" maxlength="200" required
            placeholder="Contoh: Klinik Penulisan Deskripsi Paten"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Slug URL (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $news->slug) }}" maxlength="220"
            placeholder="Otomatis dibuat dari judul jika dikosongkan"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Terbit</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <div class="flex flex-col gap-gutter-xs min-w-0">
        <label class="flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-md text-light-on-surface">URL Gambar (opsional)</span>
            <input type="text" name="image_path" x-model="imageUrl" maxlength="255"
                placeholder="https://example.com/gambar.jpg atau images/news.jpg"
                class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
        </label>
        <p class="font-body text-label-sm text-light-on-surface-variant">Gunakan URL http(s):// agar tampil di Vercel, atau path lokal <code>images/...</code></p>
    </div>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Isi Berita <span class="text-light-error">*</span></span>
        <textarea name="content" rows="7" required
            placeholder="Tulis isi berita. Pisahkan paragraf dengan baris kosong."
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">{{ old('content', $news->content) }}</textarea>
    </label>

    <div x-show="imageUrl && (imageUrl.startsWith('http://') || imageUrl.startsWith('https://') || imageUrl.startsWith('images/') || imageUrl.startsWith('/images/'))" x-cloak class="sm:col-span-2 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low max-w-xs">
        <img :src="imageUrl.startsWith('http') || imageUrl.startsWith('/') ? imageUrl : '/' + imageUrl" alt="Pratinjau gambar berita" class="w-full h-36 object-cover">
    </div>
</div>

<footer class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md mt-gutter-lg border-t border-light-outline-variant">
    <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
    </button>
</footer>
