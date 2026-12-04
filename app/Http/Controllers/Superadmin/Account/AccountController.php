<?php

namespace App\Http\Controllers\Superadmin\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Superadmin\Account\UpdateAccountPasswordRequest;
use App\Http\Requests\Superadmin\Account\UpdateProfileRequest;
use App\Models\User;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class AccountController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $imageOptimizer
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $recentLogins = DB::table('userloginlogs')
            ->where('user_id', $user->id)
            ->orderByDesc('logged_in_at')
            ->limit(8)
            ->get();

        $activeTab = $request->query('tab', 'profile');
        if (! in_array($activeTab, ['profile', 'security', 'settings'], true)) {
            $activeTab = 'profile';
        }

        if (session('errors')?->hasAny(['current_password', 'password', 'password_confirmation'])) {
            $activeTab = 'security';
        }

        return view('superadmin.account.index', [
            'user' => $user,
            'recentLogins' => $recentLogins,
            'activeTab' => $activeTab,
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $userId = $request->user()->id;
        $validated = $request->validated();

        $storedMedia = null;

        if ($request->hasFile('avatar')) {
            $storedMedia = $this->imageOptimizer->store(
                file: $request->file('avatar'),
                folder: 'avatars',
                withThumb: true,
            );
        }

        $pathsToDeleteAfterCommit = [];

        try {
            DB::transaction(function () use (
                $userId,
                $validated,
                $storedMedia,
                &$pathsToDeleteAfterCommit
            ) {
                $user = User::query()
                    ->whereKey($userId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);

                $existingProfile = $user->profile()->lockForUpdate()->first();

                $profilePayload = [
                    'phone' => $validated['phone'] ?: null,
                    'position' => $validated['position'] ?: null,
                    'address' => $validated['address'] ?: null,
                    'bio' => $validated['bio'] ?: null,
                ];

                if ($storedMedia !== null) {
                    if ($existingProfile) {
                        $pathsToDeleteAfterCommit = array_filter([
                            $existingProfile->avatar,
                            $existingProfile->avatar_thumb,
                        ]);
                    }

                    $profilePayload['avatar'] = $storedMedia['path'];
                    $profilePayload['avatar_thumb'] = $storedMedia['thumb'];
                } elseif (! empty($validated['remove_avatar'])) {
                    if ($existingProfile) {
                        $pathsToDeleteAfterCommit = array_filter([
                            $existingProfile->avatar,
                            $existingProfile->avatar_thumb,
                        ]);
                    }

                    $profilePayload['avatar'] = null;
                    $profilePayload['avatar_thumb'] = null;
                }

                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $profilePayload
                );

                if ($pathsToDeleteAfterCommit !== []) {
                    DB::afterCommit(function () use ($pathsToDeleteAfterCommit) {
                        $this->imageOptimizer->delete(...$pathsToDeleteAfterCommit);
                    });
                }
            });
        } catch (Throwable $e) {
            if ($storedMedia !== null) {
                $this->imageOptimizer->delete(
                    $storedMedia['path'],
                    $storedMedia['thumb'] ?? null
                );
            }

            throw $e;
        }

        return redirect()
            ->route('superadmin.account.index', ['tab' => 'profile'])
            ->with('ok', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(UpdateAccountPasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            $user = User::query()
                ->whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user->update([
                'password' => $validated['password'],
            ]);
        });

        Auth::logoutOtherDevices($validated['password']);

        return redirect()
            ->route('superadmin.account.index', ['tab' => 'security'])
            ->with('ok', 'Kata sandi berhasil diperbarui dan sesi perangkat lain telah diamankan.');
    }
}
