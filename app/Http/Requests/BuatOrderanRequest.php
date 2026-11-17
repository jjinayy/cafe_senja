<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuatOrderanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses dijaga middleware di rute
    }

    public function rules(): array
    {
        return [
            'no_meja' => ['required', 'integer', 'between:1,10'],
            'metode_bayar' => ['required', 'in:tunai,qris'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:pilihan_menu,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }
}