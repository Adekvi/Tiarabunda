<?php

namespace App\Http\Requests\Superadmin\Landing\Layanan;

use App\Models\Layanan\Fasilitas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FasilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->can('access-superadmin');
    }

    public function rules(): array
    {
        $butuhProdi = Fasilitas::kategoriButuhProdi($this->input('kategori'));

        return [
            'jeneng'       => ['required', 'string', 'max:150'],
            'kategori'     => ['required', 'string', Rule::in(Fasilitas::kategoriSlugs())],
            'prodi_id'     => $butuhProdi
                ? ['required', 'integer', Rule::exists('prodis', 'id')->whereNull('deleted_at')]
                : ['nullable'],
            'katrangan'    => ['nullable', 'string', 'max:5000'],
            'path_gambar'  => [
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'hapus_gambar' => ['nullable', 'boolean'],
            'urutan'       => ['nullable', 'integer', 'min:0', 'max:9999'],
            'urip'         => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'jeneng.required'        => 'Nama fasilitas wajib diisi.',
            'jeneng.max'             => 'Nama fasilitas maksimal 150 karakter.',
            'kategori.required'      => 'Kategori fasilitas wajib dipilih.',
            'kategori.in'            => 'Kategori fasilitas tidak valid.',
            'prodi_id.required'      => 'Program studi wajib dipilih untuk kategori ini.',
            'prodi_id.exists'        => 'Program studi tidak valid.',
            'path_gambar.image'      => 'File harus berupa gambar.',
            'path_gambar.mimes'      => 'Format gambar harus jpeg, jpg, png, atau webp.',
            'path_gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
            'path_gambar.dimensions' => 'Dimensi gambar maksimal 6000×6000 piksel.',
            'urutan.integer'         => 'Urutan harus berupa angka.',
            'urutan.min'             => 'Urutan minimal 0.',
            'urutan.max'             => 'Urutan maksimal 9999.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $kategori = mb_strtolower(trim((string) $this->input('kategori', '')));

        $payload = [
            'kategori'     => $kategori,
            'urip'         => $this->boolean('urip'),
            'hapus_gambar' => $this->boolean('hapus_gambar'),
            'urutan'       => $this->filled('urutan') ? $this->input('urutan') : 0,
        ];

        if (! Fasilitas::kategoriButuhProdi($kategori)) {
            $payload['prodi_id'] = null;
        }

        $this->merge($payload);
    }
}
