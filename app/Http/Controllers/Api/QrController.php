<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\QrService;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function __construct(
        private QrService $qrService
    ) {}

    public function validate(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:sessions,id',
            'token' => 'required|string',
        ]);

        $valid = $this->qrService->validate($request->session_id, $request->token);

        $session = null;
        if ($valid) {
            $session = \App\Models\Session::find($request->session_id);
        }

        return response()->json([
            'success' => true,
            'valid' => $valid,
            'session' => $session ? [
                'id' => $session->id,
                'title' => $session->title,
                'start_at' => $session->start_at,
                'end_at' => $session->end_at,
            ] : null,
        ]);
    }
}
