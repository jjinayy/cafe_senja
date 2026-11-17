<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanResepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bahan' => ['required', 'array', 'min:1'],
            'bahan.*.bahan_utama_id' => ['required', 'integer', 'exists:bahan_utama,id', 'distinct'],
            'bahan.*.takaran' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'bahan.required' => 'Resep minimal punya satu bahan.',
            'bahan.*.bahan_utama_id.distinct' => 'Satu bahan hanya boleh muncul sekali dalam resep.',
            'bahan.*.takaran.gt' => 'Takaran harus lebih dari 0.',
        ];
    }
}