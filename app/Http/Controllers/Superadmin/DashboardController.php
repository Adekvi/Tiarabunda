<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardAggregator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardAggregator $dashboard): View
    {
        return view('superadmin.index', [
            'dash' => $dashboard->for(Auth::user()),
        ]);
    }
}
