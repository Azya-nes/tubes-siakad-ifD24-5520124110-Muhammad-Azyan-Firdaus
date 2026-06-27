<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $nidn = $this->route('dosen')?->nidn;

        return [
            'nidn' => ['required', 'string', 'size:10', 'unique:dosen,nidn' . ($nidn ? ",$nidn" : '')],
            'nama' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'nidn.required' => 'NIDN harus diisi.',
            'nidn.size' => 'NIDN harus 10 digit.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama maksimal 50 karakter.',
        ];
    }
}
