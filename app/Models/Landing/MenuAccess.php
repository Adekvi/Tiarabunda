<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MenuAccess extends Model
{
    protected $fillable = ['role'];

    public function menuable(): MorphTo
    {
        return $this->morphTo();
    }
}
