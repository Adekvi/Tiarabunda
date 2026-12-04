<?php

namespace App\Http\Controllers\Superadmin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $imageOptimizer
    ) {}

    public const ROLES = [
        'superadmin' => 'Super Admin',
        'admin' => 'Admin Konten',
        'user' => 'User Biasa',
    ];

    public function index(): View
    {
        $sessionLifetimeMinutes = (int) config('session.lifetime', 120);
        $activeThreshold = now()->subMinutes($sessionLifetimeMinutes)->timestamp;
        $sessionDriver = config('session.driver');
        $sessionTable = config('session.table', 'sessions');
        $currentUserId = Auth::id();

        $activeSessions = collect();
        if ($sessionDriver === 'database') {
            $activeSessions = DB::table($sessionTable)
                ->whereNotNull('user_id')
                ->where('last_activity', '>=', $activeThreshold)
                ->selectRaw('user_id, COUNT(*) AS session_count, MAX(last_activity) AS last_seen, MAX(ip_address) AS last_ip')
                ->groupBy('user_id')
                ->get()
                ->keyBy('user_id');
        }

        $lastLogins = DB::table('userloginlogs')
            ->selectRaw('user_id, MAX(logged_in_at) AS last_login_at, COUNT(*) AS total_logins')
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $onlineUserIds = [];

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->orderByRaw("FIELD(role, 'superadmin', 'admin', 'user')")
            ->orderBy('name')
            ->get()
            ->map(function ($user) use ($activeSessions, $lastLogins, $currentUserId, &$onlineUserIds) {
                $sess = $activeSessions->get($user->id);
                $log = $lastLogins->get($user->id);

                $isCurrentUser = ($user->id === $currentUserId);
                $isOnline = ($sess !== null) || $isCurrentUser;

                if ($isOnline) {
                    $onlineUserIds[] = $user->id;
                }

                $user->setAttribute('is_online', $isOnline);
                $user->setAttribute('active_session_count', max(
                    (int) ($sess->session_count ?? 0),
                    $isCurrentUser ? 1 : 0
                ));
                $user->setAttribute('last_seen_ts', $sess->last_seen ?? ($isCurrentUser ? now()->timestamp : null));
                $user->setAttribute('last_login_at', $log->last_login_at ?? null);
                $user->setAttribute('total_logins', (int) ($log->total_logins ?? 0));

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
            'users' => $users,
            'recentLogs' => $recentLogs,
            'roles' => self::ROLES,
            'onlineCount' => count(array_unique($onlineUserIds)),
            'todayLoginCount' => DB::table('userloginlogs')
                ->whereDate('logged_in_at', today())
                ->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => $validated['password'], // otomatis di-hash oleh cast 'hashed' di Model User
            'email_verified_at' => now(),
        ]);

        return back()->with('ok', 'Akun baru berhasil didaftarkan.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'superadmin') {
            return back()->with('err', 'Anda tidak dapat menurunkan role Super Admin milik Anda sendiri.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('ok', "Role {$user->name} diperbarui menjadi " . self::ROLES[$validated['role']] . '.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update(['password' => $validated['password']]);

        // Putus sesi lama user tersebut demi keamanan
        DB::table('sessions')->where('user_id', $user->id)->delete();

        return back()->with('ok', "Kata sandi {$user->name} berhasil diperbarui dan sesi lama diakhiri.");
    }

    public function revokeSessions(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Gunakan tombol Keluar di pojok bawah sidebar untuk mengakhiri sesi Anda sendiri.');
        }

        DB::table('sessions')->where('user_id', $user->id)->delete();

        return back()->with('ok', "Semua sesi aktif milik {$user->name} telah diputus.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('err', 'Akun yang sedang Anda gunakan tidak dapat dihapus.');
        }

        $name = $user->name;
        $avatarPaths = array_filter([
            $user->profile?->avatar,
            $user->profile?->avatar_thumb,
        ]);

        DB::transaction(function () use ($user, $avatarPaths) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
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
