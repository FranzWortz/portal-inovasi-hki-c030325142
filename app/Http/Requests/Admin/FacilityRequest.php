<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $imagePath = trim((string) $this->input('image_path', ''));
        $this->merge([
            'image_path' => $imagePath === '' ? null : $imagePath,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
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
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 150 karakter.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'image_path.max' => 'URL atau path gambar maksimal 255 karakter.',
        ];
    }
}
