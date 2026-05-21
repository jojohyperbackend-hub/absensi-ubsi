<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal'  => ['required', 'date'],
            'check_in' => ['required', 'date_format:H:i'],
            'status'   => ['required', 'in:hadir,terlambat'],
        ];
    }
}