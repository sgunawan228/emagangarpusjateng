<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Data Akun
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            
            // Data Mahasiswa
            'nim' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', 'max:100'],
            'universitas' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string'],
            
            // Data Magang
            'tanggal_mulai_magang' => ['nullable', 'date'],
            'tanggal_selesai_magang' => ['nullable', 'date', 'after_or_equal:tanggal_mulai_magang'],
            
            // Foto Profil
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }
}
