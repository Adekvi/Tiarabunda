<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class CspReportController extends Controller
{
    public function store(Request $request): Response
    {
        $payload = $request->json()->all() ?: [];

        Log::channel('security')->warning('csp_violation', [
            'ip'      => $request->ip(),
            'ua'      => substr((string) $request->userAgent(), 0, 255),
            'report'  => $payload,
        ]);

        return response()->noContent();
    }
}
