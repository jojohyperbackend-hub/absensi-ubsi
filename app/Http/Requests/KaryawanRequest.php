<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KaryawanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('karyawan')?->user_id;

        return [
            'name'       => ['required', 'string', 'max:255'],
            'username'   => ['required', 'string', 'unique:users,username,' . $userId],
            'password'   => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'min:6'],
            'nip'        => ['required', 'string', 'unique:karyawans,nip,' . $this->route('karyawan')?->id],
            'nama'       => ['required', 'string', 'max:255'],
            'jabatan'    => ['required', 'string', 'max:255'],
            'departemen' => ['required', 'string', 'max:255'],
            'no_telp'    => ['nullable', 'string', 'max:20'],
            'status'     => ['required', 'in:aktif,nonaktif'],
        ];
    }
}