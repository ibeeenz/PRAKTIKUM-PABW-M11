<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'stok' => ['required', 'integer', 'min:0'],
            // Sampul opsional, maksimal 2 MB (2048 KB), hanya jpg/jpeg/png
            'cover' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'cover.mimes' => 'Sampul harus berformat jpg, jpeg, atau png.',
            'cover.uploaded' => 'Sampul gagal diunggah, periksa ukuran file.',
        ];
    }
}
