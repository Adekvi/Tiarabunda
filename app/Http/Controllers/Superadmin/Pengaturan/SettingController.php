<?php

namespace App\Http\Controllers\Superadmin\Pengaturan;

use App\Auth\UserRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user?->role instanceof UserRole && $user->role->canAccessPanel(),
            403
        );

        $roleLabel = $user->role instanceof UserRole
            ? $user->role->label()
            : ($user->role_label ?? 'Tidak diketahui');

        return view('superadmin.setting.index', [
            'user'           => $user,
            'roleLabel'      => $roleLabel,
            'sessionLifetime' => (int) config('session.lifetime', 120),
        ]);
    }
}
