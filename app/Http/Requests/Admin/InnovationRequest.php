<?php

namespace App\Http\Requests\Admin;

use App\Models\Innovation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InnovationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Prepare input before validation.
     */
    protected function prepareForValidation(): void
    {
        $registrationNumber = trim((string) $this->input('registration_number', ''));
        $imagePath = trim((string) $this->input('image_path', ''));
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'registration_number' => $registrationNumber === '' ? null : $registrationNumber,
            'image_path' => $imagePath === '' ? null : $imagePath,
            'submission_date' => $this->input('submission_date') ?: null,
            'slug' => $slug === '' ? null : Str::slug($slug),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Innovation|null $innovation */
        $innovation = $this->route('innovation');

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('innovations', 'slug')->ignore($innovation?->id),
            ],
            'inventor' => ['required', 'string', 'max:150'],
            'ip_type' => ['required', Rule::in(Innovation::IP_TYPES)],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Innovation::STATUSES)],
            'submission_date' => ['nullable', 'date'],
            'summary' => ['required', 'string', 'max:10000'],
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
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul inovasi wajib diisi.',
            'title.max' => 'Judul inovasi maksimal 200 karakter.',
            'slug.unique' => 'Slug sudah digunakan oleh inovasi lain.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'inventor.required' => 'Nama inventor wajib diisi.',
            'inventor.max' => 'Nama inventor maksimal 150 karakter.',
            'ip_type.required' => 'Jenis HKI wajib dipilih.',
            'ip_type.in' => 'Jenis HKI yang dipilih tidak valid.',
            'registration_number.max' => 'Nomor pendaftaran maksimal 100 karakter.',
            'status.required' => 'Status HKI wajib dipilih.',
            'status.in' => 'Status HKI yang dipilih tidak valid.',
            'submission_date.date' => 'Format tanggal pengajuan tidak valid.',
            'summary.required' => 'Ringkasan inovasi wajib diisi.',
            'image_path.max' => 'URL atau path gambar maksimal 255 karakter.',
        ];
    }
}
