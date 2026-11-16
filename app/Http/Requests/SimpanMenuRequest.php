<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpanMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Checkbox yang tidak dicentang tidak dikirim browser, jadi diubah ke true/false dulu.
    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif')]);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'harga_jual' => ['required', 'integer', 'min:1'],
            'aktif' => ['boolean'],
        ];
    }
}