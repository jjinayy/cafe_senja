<?php

namespace App\Http\Requests;

use App\Models\BahanUtama;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanBahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses sudah dijaga middleware peran:manajer di rute
    }

    // Dijalankan sebelum validasi: buat kunci nama (huruf kecil, tanpa spasi tepi).
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_normal' => BahanUtama::normalkanNama((string) $this->input('nama', '')),
        ]);
    }

    public function rules(): array
    {
        $bahan = $this->route('bahan'); // null saat tambah, model BahanUtama saat ubah

        return [
            'nama' => ['required', 'string', 'max:100'],
            'nama_normal' => ['required', Rule::unique('bahan_utama', 'nama_normal')->ignore($bahan?->id)],
            'satuan' => [$bahan ? 'nullable' : 'required', Rule::in(['g', 'ml', 'pcs'])],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_normal.unique' => 'Nama bahan sudah ada. Huruf besar/kecil dan spasi di tepi dianggap sama.',
        ];
    }
}