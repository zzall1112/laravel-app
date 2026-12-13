<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna diizinkan untuk membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Dapatkan aturan validasi yang berlaku untuk permintaan ini.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'required', 
                'email', 
                'max:255', 
                Rule::unique('users', 'email')->ignore($this->user()->id)
            ],
            'phone'    => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:100'],
            'address'  => ['nullable', 'string', 'max:500'],
            'avatar'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan validasi kustom (Opsional).
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'Alamat email ini sudah digunakan oleh pengguna lain.',
            'avatar.max'   => 'Ukuran foto profil tidak boleh lebih dari 2MB.',
            'avatar.image' => 'File yang diunggah harus berupa gambar.',
        ];
    }
}