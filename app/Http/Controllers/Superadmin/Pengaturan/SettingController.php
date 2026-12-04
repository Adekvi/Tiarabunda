<?php

namespace App\Http\Controllers\Superadmin\Pengaturan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        return view('superadmin.setting.index', [
            'user' => $request->user(),
            'sessionLifetime' => (int) config('session.lifetime', 120),
        ]);
    }
}
