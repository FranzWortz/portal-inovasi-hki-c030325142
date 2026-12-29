@php $isEdit = $announcement->exists; @endphp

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

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Judul Pengumuman <span class="text-light-error">*</span></span>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" maxlength="200" required
            placeholder="Contoh: Pembukaan Insentif Pendaftaran Paten Gelombang II"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <label class="flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Terbit</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}"
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
    </label>

    <label class="sm:col-span-2 flex flex-col gap-gutter-xs min-w-0">
        <span class="font-label text-label-md text-light-on-surface">Isi Pengumuman <span class="text-light-error">*</span></span>
        <textarea name="content" rows="6" required placeholder="Tulis isi pengumuman..."
            class="w-full min-w-0 px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">{{ old('content', $announcement->content) }}</textarea>
    </label>
</div>

<footer class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md mt-gutter-lg border-t border-light-outline-variant">
    <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-secondary text-light-on-secondary font-label text-label-lg hover:bg-light-primary transition-colors">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
    </button>
</footer>
