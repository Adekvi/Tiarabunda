<?php

namespace App\Http\Requests\Superadmin\Landing\Profil;

use App\Models\Profil\Struktur;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StrukturRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-superadmin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'parent_id'   => $this->filled('parent_id') ? (int) $this->input('parent_id') : null,
            'kunci_induk' => $this->filled('kunci_induk')
                ? str($this->input('kunci_induk'))->trim()->slug('_')->toString()
                : null,
            'urutan'      => $this->filled('urutan') ? (int) $this->input('urutan') : 0,
            'urip'        => $this->boolean('urip'),
        ]);
    }

    public function rules(): array
    {
        /** @var Struktur|null $current */
        $current = $this->route('struktur');
        $blockedIds = $current instanceof Struktur
            ? array_merge([$current->id], Struktur::descendantIdsOf((int) $current->id))
            : [];

        return [
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('strukturs', 'id')->whereNull('deleted_at'),
                Rule::notIn($blockedIds),
            ],
            'judhul'      => ['required', 'string', 'max:255'],
            'jeneng'      => ['nullable', 'string', 'max:255'],
            'kunci_induk' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('strukturs', 'kunci_induk')
                    ->ignore($current?->id)
                    ->whereNull('deleted_at'),
            ],
            'foto'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'hapus_foto'  => ['nullable', 'boolean'],
            'urutan'      => ['required', 'integer', 'min:0', 'max:9999'],
            'urip'        => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.not_in' => 'Atasan / induk tidak boleh dirinya sendiri atau bawahannya.',
            'judhul.required'  => 'Jabatan / unit struktur wajib diisi.',
            'kunci_induk.unique' => 'Kunci induk sudah digunakan oleh unit lain.',
            'foto.image'       => 'File foto harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto.max'         => 'Ukuran foto maksimal 3 MB.',
        ];
    }
}
