<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoanRequest extends FormRequest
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
        'book_id'         => ['sometimes', 'required', 'integer', 'exists:books,id'],
        'tanggal_pinjam'  => ['sometimes', 'required', 'date'],
        'tanggal_kembali' => ['sometimes', 'nullable', 'date', 'after_or_equal:tanggal_pinjam'],
        'status'          => ['sometimes', 'required', Rule::in(['Dipinjam', 'Dikembalikan'])],
    ];
}
}
