<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLapanganRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // The authorization to update a specific lapangan
        // will be handled by the LapanganPolicy.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],

            'description' => ['nullable', 'string'],
            'fasilitas' => ['nullable', 'array'], // Expect an array after preparation
            'alamat' => ['required', 'string', 'min:10'],
            'regency' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'google_maps_url' => ['required', 'url'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->has('fasilitas') && is_string($this->fasilitas)) {
            $this->merge([
                'fasilitas' => array_filter(array_map('trim', explode(',', $this->fasilitas)))
            ]);
        }
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alamat.required' => 'Maaf, alamat lengkap WAJIB diisi agar pelanggan bisa menemukan lapangan Anda.',
            'alamat.min' => 'Alamat terlalu singkat. Mohon tuliskan alamat lengkap (minimal 10 karakter).',
            'google_maps_url.required' => 'Link Google Maps WAJIB diisi untuk panduan navigasi pelanggan.',
            'regency.required' => 'Kabupaten/Kota wajib dipilih.',
            'district.required' => 'Kecamatan wajib dipilih.',
        ];
    }
}
