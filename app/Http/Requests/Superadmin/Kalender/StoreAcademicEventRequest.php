<?php

namespace App\Http\Requests\Superadmin\Kalender;

use App\Models\Kalender\AcademicEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => is_string($this->title) ? trim($this->title) : $this->title,
            'location' => is_string($this->location) ? trim($this->location) : $this->location,
            'description' => is_string($this->description) ? trim($this->description) : $this->description,
            'end_date' => $this->end_date ?: $this->start_date,
            'is_holiday' => $this->boolean('is_holiday'),
            'is_public' => $this->boolean('is_public'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::in(array_keys(AcademicEvent::CATEGORIES))],
            'academic_year' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', Rule::in(['ganjil', 'genap', 'pendek'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_holiday' => ['boolean'],
            'is_public' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul agenda akademik wajib diisi.',
            'academic_year.regex' => 'Format tahun akademik harus seperti 2026/2027.',
            'start_date.required' => 'Tanggal mulai wajib dipilih.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }
}
