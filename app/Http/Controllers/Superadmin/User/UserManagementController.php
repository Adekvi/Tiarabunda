<?php

namespace App\Http\Controllers\Superadmin\User;

use App\Auth\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $imageOptimizer
    ) {}

    /** @var array<string, string> Kompatibilitas konstanta lama, sinkron dengan App\Auth\UserRole */
    public const ROLES = [
        'superadmin'   => 'Super Administrator',
        'admin_umum'   => 'Admin Umum',
        'admin_berita' => 'Admin Berita',
        'admin_lpm'    => 'Admin LPM',
        'admin_lppm'   => 'Admin LPPM',
        'user'         => 'Pengguna Umum',
    ];

    public function index(): View
    {
        $sessionLifetimeMinutes = (int) config('session.lifetime', 60);
        $activeThreshold        = now()->subMinutes($sessionLifetimeMinutes)->timestamp;
        $sessionDriver          = (string) config('session.driver');
        $currentUserId          = Auth::id();

        $activeSessions = $this->getActiveSessions($sessionDriver, $activeThreshold);

        $lastLogins = DB::table('userloginlogs')
            ->selectRaw('user_id, MAX(logged_in_at) AS last_login_at, COUNT(*) AS total_logins')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $onlineUserIds = [];

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'is_active', 'created_at'])
            ->orderByRaw(UserRole::sortOrderCaseSql('role'))
            ->orderBy('name')
            ->get()
            ->map(function ($user) use ($activeSessions, $lastLogins, $currentUserId, &$onlineUserIds) {
                $sess = $activeSessions->get($user->id);
                $log  = $lastLogins->get($user->id);

                $isCurrentUser = ($user->id === $currentUserId);
                $isOnline      = ($sess !== null) || $isCurrentUser;

                if ($isOnline) {
                    $onlineUserIds[] = $user->id;
                }

                $user->setAttribute('is_online', $isOnline);
                $user->setAttribute('active_session_count', max(
                    (int) ($sess['session_count'] ?? 0),
                    $isCurrentUser ? 1 : 0
                ));
                $user->setAttribute('last_seen_ts', $sess['last_seen'] ?? ($isCurrentUser ? now()->timestamp : null));
                $user->setAttribute('last_login_at', $log->last_login_at ?? null);
                $user->setAttribute('total_logins', (int) ($log->total_logins ?? 0));

                $user->setAttribute(
                    'role_value',
                    $user->role instanceof UserRole ? $user->role->value : (string) $user->role
                );

                return $user;
            });

        $recentLogs = DB::table('userloginlogs AS l')
            ->join('users AS u', 'u.id', '=', 'l.user_id')
            ->select([
                'l.id',
                'l.ip_address',
                'l.device',
                'l.browser',
                'l.logged_in_at',
                'u.id AS user_id',
                'u.name',
                'u.email',
                'u.role',
            ])
            ->orderByDesc('l.logged_in_at')
            ->limit(25)
            ->get();

        return view('superadmin.user.index', [
            'users'           => $users,
            'recentLogs'      => $recentLogs,
            'roles'           => UserRole::options(),
            'onlineCount'     => count(array_unique($onlineUserIds)),
            'todayLoginCount' => DB::table('userloginlogs')
                ->whereDate('logged_in_at', today())
                ->count(),
        ]);
    }

    private function getActiveSessions(string $driver, int $activeThreshold): Collection
    {
        if ($driver === 'database') {
            $sessionTable = config('session.table', 'sessions');

            return DB::table($sessionTable)
                ->whereNotNull('user_id')
                ->where('last_activity', '>=', $activeThreshold)
                ->selectRaw('user_id, COUNT(*) AS session_count, MAX(last_activity) AS last_seen')
                ->groupBy('user_id')
                ->get()
                ->mapWithKeys(fn($row) => [
                    $row->user_id => [
                        'session_count' => (int) $row->session_count,
                        'last_seen'     => (int) $row->last_seen,
                    ],
                ]);
        }

        if ($driver === 'file') {
            $sessionPath = config('session.files', storage_path('framework/sessions'));
            if (! File::isDirectory($sessionPath)) {
                return collect();
            }

            $grouped = [];
            foreach (File::files($sessionPath) as $file) {
                $lastModified = $file->getMTime();
                if ($lastModified < $activeThreshold) {
                    continue;
                }

                $userId = $this->extractUserIdFromSessionFile($file->getPathname());
                if ($userId !== null) {
                    if (! isset($grouped[$userId])) {
                        $grouped[$userId] = ['session_count' => 0, 'last_seen' => 0];
                    }
                    $grouped[$userId]['session_count']++;
                    $grouped[$userId]['last_seen'] = max($grouped[$userId]['last_seen'], $lastModified);
                }
            }

            return collect($grouped);
        }

        return collect();
    }

    private function terminateUserSessions(int $userId): void
    {
        $driver = config('session.driver');

        if ($driver === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $userId)
                ->delete();
            return;
        }

        if ($driver === 'file') {
            $sessionPath = config('session.files', storage_path('framework/sessions'));
            if (! File::isDirectory($sessionPath)) {
                return;
            }

            foreach (File::files($sessionPath) as $file) {
                if ($this->extractUserIdFromSessionFile($file->getPathname()) === $userId) {
                    @unlink($file->getPathname());
                }
            }
        }
    }

    private function extractUserIdFromSessionFile(string $filepath): ?int
    {
        $raw = @file_get_contents($filepath);
        if ($raw === false || $raw === '') {
            return null;
        }

        try {
            $payload = config('session.encrypt') ? decrypt($raw) : $raw;
            $data    = @unserialize($payload, ['allowed_classes' => false]);

            if (! is_array($data)) {
                return null;
            }

            foreach ($data as $key => $value) {
                if (str_starts_with((string) $key, 'login_web_') && is_numeric($value)) {
                    return (int) $value;
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'role'     => ['required', Rule::in(array_keys(UserRole::options()))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.unique'       => 'Email tersebut sudah terdaftar.',
            'role.in'            => 'Role yang dipilih tidak valid.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::query()->create([
            'name'              => $validated['name'],
            'email'             => strtolower(trim($validated['email'])),
            'role'              => $validated['role'],
            'is_active'         => true,
            'password'          => $validated['password'],
            'email_verified_at' => now(),
        ]);

        return back()->with('ok', 'Akun baru berhasil didaftarkan.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(UserRole::options()))],
        ]);

        $newRole = UserRole::from($validated['role']);

        if ($user->id === $request->user()->id && $newRole !== UserRole::SUPERADMIN) {
            return back()->with('err', 'Anda tidak dapat menurunkan role Super Administrator milik Anda sendiri.');
        }

        $user->update(['role' => $newRole->value]);
        $user->flushMenuAccessCache();

        if (! $newRole->canAccessPanel()) {
            $this->terminateUserSessions($user->id);
        }

        return back()->with('ok', "Role {$user->name} diperbarui menjadi {$newRole->label()}.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update(['password' => $validated['password']]);
        $this->terminateUserSessions($user->id);

        return back()->with('ok', "Kata sandi {$user->name} berhasil diperbarui dan sesi lama diakhiri.");
    }

    public function revokeSessions(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Gunakan tombol Keluar di pojok bawah sidebar untuk mengakhiri sesi Anda sendiri.');
        }

        $this->terminateUserSessions($user->id);

        return back()->with('ok', "Semua sesi aktif milik {$user->name} telah diputus.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Akun yang sedang Anda gunakan tidak dapat dihapus.');
        }

        $name        = $user->name;
        $avatarPaths = array_filter([
            $user->profile?->avatar,
            $user->profile?->avatar_thumb,
        ]);

        DB::transaction(function () use ($user, $avatarPaths) {
            $this->terminateUserSessions($user->id);
            $user->delete();

            if ($avatarPaths !== []) {
                DB::afterCommit(function () use ($avatarPaths) {
                    $this->imageOptimizer->delete(...$avatarPaths);
                });
            }
        });

        return back()->with('ok', "Akun {$name} berhasil dihapus.");
    }
}
