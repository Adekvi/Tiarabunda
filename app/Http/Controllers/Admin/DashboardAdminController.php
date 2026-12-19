<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardAggregator;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardAdminController extends Controller
{
    public function __invoke(DashboardAggregator $dashboard): View
    {
        return view('admin.index', [
            'dash' => $dashboard->for(Auth::user()),
        ]);
    }
}
