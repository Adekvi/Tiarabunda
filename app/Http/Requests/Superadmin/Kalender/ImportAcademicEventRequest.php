<?php

namespace App\Http\Requests\Superadmin\Kalender;

use Illuminate\Foundation\Http\FormRequest;

class ImportAcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'update_existing' => $this->boolean('update_existing'),
        ]);
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:5120', // 5 MB
                'mimes:xlsx,xls,csv,txt',
            ],
            'update_existing' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Silakan pilih file Excel (.xlsx, .xls) atau .csv terlebih dahulu.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.max' => 'Ukuran berkas maksimal 5 MB.',
            'file.mimes' => 'Format berkas harus berupa .xlsx, .xls, atau .csv.',
        ];
    }
}
