<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ThemeController extends Controller
{
    public function update(Request $request): Response
    {
        $data = $request->validate([
            'mode' => ['required', 'in:light,dark,system'],
        ]);

        $user = $request->user();

        if ($user->theme_mode !== $data['mode']) {
            $user->forceFill(['theme_mode' => $data['mode']])->saveQuietly();
        }

        return response()->noContent();
    }
}
