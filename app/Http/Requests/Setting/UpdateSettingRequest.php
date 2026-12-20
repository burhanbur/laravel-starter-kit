<?php

namespace App\Http\Requests\Setting;

use App\Http\Requests\BaseFormRequest;

class UpdateSettingRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'settings.required' => 'Data pengaturan wajib diisi',
            'settings.array' => 'Format data pengaturan tidak valid',
            'settings.*.max' => 'Nilai pengaturan maksimal 2000 karakter',
        ];
    }
}
