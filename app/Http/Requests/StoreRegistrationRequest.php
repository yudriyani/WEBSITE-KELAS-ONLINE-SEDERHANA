<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Rapikan email sebelum divalidasi supaya "A@x.com" dan "a@x.com" dianggap sama
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
        ]);
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:150',
                // KF-09: satu email hanya boleh sekali di kelas yang sama
                Rule::unique('registrations', 'email')
                    ->where('course_id', $this->route('course')->id),
            ],
            'phone' => ['required', 'regex:/^[0-9+\s-]{9,15}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'name.max'       => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid, contoh: nama@gmail.com.',
            'email.unique'   => 'Email ini sudah terdaftar di kelas ini.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex'    => 'Nomor telepon hanya boleh berisi angka (9 sampai 15 digit), contoh: 081234567890.',
        ];
    }
}