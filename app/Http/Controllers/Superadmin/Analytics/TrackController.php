<?php

namespace App\Http\Controllers\Superadmin\Analytics;

use App\Http\Controllers\Controller;
use App\Services\Analytics\PageViewRecorder;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function __invoke(Request $r, PageViewRecorder $recorder)
    {
        $d = $r->validate([
            'id'       => 'required|uuid',
            'v'        => 'required|uuid',
            'path'     => 'required|string|max:191',
            'ref'      => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:0|max:' . config('analytics.max_duration'),
        ]);
        $recorder->record($d, (string) $r->userAgent(), $r->getHost());
        return response()->noContent();
    }
}
