<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $imagePath = trim((string) $this->input('image_path', ''));
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'image_path' => $imagePath === '' ? null : $imagePath,
            'slug' => $slug === '' ? null : Str::slug($slug),
            'published_at' => $this->input('published_at') ?: null,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var News|null $news */
        $news = $this->route('news');

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('news', 'slug')->ignore($news?->id),
            ],
            'content' => ['required', 'string', 'max:20000'],
            'image_path' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }
                    $path = (string) $value;
                    $isHttp = Str::startsWith($path, ['http://', 'https://']) && filter_var($path, FILTER_VALIDATE_URL) !== false;
                    $isLocalImage = Str::startsWith($path, ['images/', '/images/']) && ! Str::contains($path, ['..', '\\']);
                    if (! $isHttp && ! $isLocalImage) {
                        $fail('URL gambar harus berupa alamat http(s):// yang valid atau path lokal images/...');
                    }
                },
            ],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 200 karakter.',
            'slug.unique' => 'Slug sudah digunakan oleh berita lain.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'content.required' => 'Isi berita wajib diisi.',
            'image_path.max' => 'URL atau path gambar maksimal 255 karakter.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
