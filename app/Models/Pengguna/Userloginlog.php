<?php

namespace App\Models\Pengguna;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Userloginlog extends Model
{
    public $timestamps = false;

    protected $table = 'userloginlogs';

    protected $fillable = [
        'user_id',
        'ip_address',
        'device',
        'browser',
        'user_agent',
        'logged_in_at',
    ];

    protected function casts(): array
    {
        return [
            'logged_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
