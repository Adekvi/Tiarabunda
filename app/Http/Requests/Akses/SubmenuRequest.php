<?php

namespace App\Http\Requests\Akses;

use App\Http\Controllers\Superadmin\User\UserManagementController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class SubmenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-superadmin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'urip'          => $this->boolean('urip', true),
            'tampil_ngarep' => $this->boolean('tampil_ngarep', true),
            'tampil_admin'  => $this->boolean('tampil_admin', false),
        ]);

        if ($this->has('blok_isi') && is_string($this->blok_isi)) {
            $raw = trim($this->blok_isi);

            if ($raw === '') {
                $this->merge(['blok_isi' => null]);
                return;
            }

            $decoded = json_decode($raw, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $this->merge(['blok_isi' => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        /** @var \App\Models\Landing\Menu|null $menu */
        $menu = $this->route('menu');

        /** @var \App\Models\Landing\Submenu|null $submenu */
        $submenu = $this->route('submenu');

        $assignableRoles = array_diff(
            array_keys(UserManagementController::ROLES),
            ['superadmin']
        );

        return [
            'judhul'        => ['required', 'string', 'max:150'],
            'tandha'        => [
                'nullable',
                'string',
                'max:150',
                'alpha_dash',
                Rule::unique('submenus', 'tandha')
                    ->where(fn($q) => $q->where('menu_id', $menu?->id))
                    ->ignore($submenu?->id),
            ],
            'sub_judhul'    => ['nullable', 'string', 'max:200'],
            'urutan'        => ['nullable', 'integer', 'min:0', 'max:9999'],
            'urip'          => ['boolean'],
            'tampil_ngarep' => ['boolean'],
            'tampil_admin'  => ['boolean'],
            'ikon'          => ['nullable', 'string', 'max:60'],
            'rute' => [
                'nullable',
                'string',
                'max:190',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $val = trim((string) $value);
                    if ($val === '' || str_starts_with($val, '/') || str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
                        return;
                    }

                    if ($this->boolean('tampil_admin') && ! Route::has($val)) {
                        $fail("Nama route '{$val}' belum terdaftar di file routes.");
                    }
                },
            ],
            'blok_isi'      => ['nullable', 'array'],
            'roles'         => ['nullable', 'array'],
            'roles.*'       => ['string', Rule::in($assignableRoles)],
        ];
    }

    public function messages(): array
    {
        return [
            'judhul.required'   => 'Nama submenu wajib diisi.',
            'tandha.alpha_dash' => 'Slug hanya boleh huruf, angka, strip, dan garis bawah.',
            'tandha.unique'     => 'Slug sudah dipakai di menu ini.',
            'rute'              => 'Nama route tidak valid.',
            'blok_isi.array'    => 'Format JSON pada Blok Konten Landing Page tidak valid. Pastikan tanda kurung siku [ ] dan kurung kurawal { } sudah sesuai.',
        ];
    }
}
