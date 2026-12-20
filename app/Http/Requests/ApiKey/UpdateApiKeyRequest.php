<?php

namespace App\Http\Requests\ApiKey;

use App\Http\Requests\BaseFormRequest;

class UpdateApiKeyRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'application' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'ip_whitelist' => ['nullable', 'string', 'max:2000'],
            'permissions' => ['nullable', 'string', 'max:2000'],
            'rate_limit' => ['required', 'integer', 'min:1', 'max:100000'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama API key wajib diisi',
            'name.max' => 'Nama API key maksimal 255 karakter',
            'application.max' => 'Nama aplikasi maksimal 255 karakter',
            'rate_limit.required' => 'Rate limit wajib diisi',
            'rate_limit.integer' => 'Rate limit harus berupa angka',
            'rate_limit.min' => 'Rate limit minimal 1 request per menit',
            'rate_limit.max' => 'Rate limit maksimal 100.000 request per menit',
            'expires_at.date' => 'Format tanggal kedaluwarsa tidak valid',
        ];
    }
}
