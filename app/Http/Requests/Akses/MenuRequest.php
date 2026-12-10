<?php

namespace App\Http\Requests\Akses;

use App\Http\Controllers\Superadmin\User\UserManagementController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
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
    }

    public function rules(): array
    {
        $menu = $this->route('menu');

        $assignableRoles = array_diff(array_keys(UserManagementController::ROLES), ['superadmin']);

        return [
            'judhul'        => ['required', 'string', 'max:150'],
            'tandha'        => ['nullable', 'string', 'max:150', 'alpha_dash', Rule::unique('menus', 'tandha')->ignore($menu?->id)],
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
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in($assignableRoles)],
        ];
    }

    public function messages(): array
    {
        return [
            'judhul.required'    => 'Nama menu wajib diisi.',
            'tandha.alpha_dash'  => 'Slug hanya boleh huruf, angka, strip, dan garis bawah.',
            'rute'               => 'Nama route tidak valid.',
        ];
    }
}
