<?php

namespace App\Http\Requests;

use App\Enums\CourseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'instructor'  => ['required', 'string', 'max:100'],
            'price'       => ['required', 'integer', 'min:0'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'      => ['required', Rule::enum(CourseStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul kelas wajib diisi.',
            'title.max'            => 'Judul kelas maksimal 150 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'instructor.required'  => 'Nama instruktur wajib diisi.',
            'price.required'       => 'Harga wajib diisi (isi 0 jika gratis).',
            'price.integer'        => 'Harga harus berupa angka bulat.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'image.image'          => 'File harus berupa gambar.',
            'image.mimes'          => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
            'status.required'      => 'Status wajib dipilih.',
            'status.enum'          => 'Status tidak valid.',
        ];
    }
}