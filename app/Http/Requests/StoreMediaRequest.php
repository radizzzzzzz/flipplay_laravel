<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    /**
     * [Form Request Validation] Izinkan semua request API mengakses validasi ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * [Form Request Validation & Error 422] Aturan validasi untuk POST (create) dan PATCH (update parsial).
     * Jika validasi gagal, Laravel otomatis mengembalikan HTTP 422 Unprocessable Entity.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Gunakan 'sometimes' pada PATCH agar field opsional saat update parsial, dan 'required' pada POST
        $presenceRule = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'title' => [
                $presenceRule,
                'required',
                'string',
                'max:255',
                // Abaikan ID media yang sedang di-update agar tidak bentrok dengan judulnya sendiri
                Rule::unique('media', 'title')->ignore($this->route('medium')),
            ],
            'type' => [$presenceRule, 'required', 'string', 'in:movie,series,music,podcast'],
            'genre' => [$presenceRule, 'required', 'string', 'max:255'],
            'release_year' => ['nullable', 'integer', 'min:1901', 'max:' . (date('Y') + 1)],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * [Form Request Validation] Pesan error kustom Bahasa Indonesia untuk response 422.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.string' => 'Judul media harus berupa teks.',
            'title.max' => 'Judul media maksimal 255 karakter.',
            'title.unique' => 'Judul media sudah terdaftar.',
            'type.required' => 'Tipe media wajib diisi.',
            'type.string' => 'Tipe media harus berupa teks.',
            'type.in' => 'Tipe media harus salah satu dari: movie, series, music, atau podcast.',
            'genre.required' => 'Genre media wajib diisi.',
            'genre.string' => 'Genre media harus berupa teks.',
            'genre.max' => 'Genre media maksimal 255 karakter.',
            'release_year.integer' => 'Tahun rilis harus berupa angka.',
            'release_year.min' => 'Tahun rilis minimal 1901.',
            'release_year.max' => 'Tahun rilis tidak boleh melebihi tahun depan.',
            'description.string' => 'Deskripsi harus berupa teks.',
        ];
    }
}
