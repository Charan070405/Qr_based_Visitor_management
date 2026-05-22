<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisitorPass;
use App\Models\ScanLog;
use Carbon\Carbon;

class ScanController extends Controller
{
    // SCAN API
    public function scan(Request $request)
    {
        $pass = VisitorPass::where('uuid', $request->uuid)->first();

        if (!$pass) {
            ScanLog::create([
                'uuid'       => $request->uuid,
                'scanner_id' => auth()->id(),
                'result'     => 'invalid',
                'scanned_at' => now(),
            ]);

            return response()->json(['status' => 'invalid', 'message' => SCAN_INVALID]);
        }

        if ($pass->status !== PASS_STATUS_APPROVED) {
            return response()->json(['status' => 'not_approved', 'message' => SCAN_NOT_APPROVED]);
        }

        $now       = Carbon::now(APP_TIMEZONE);
        $validFrom = Carbon::parse($pass->valid_from, APP_TIMEZONE);
        $validTo   = Carbon::parse($pass->valid_to,   APP_TIMEZONE);

        if ($now->lt($validFrom) || $now->gt($validTo)) {
            return response()->json(['status' => 'expired', 'message' => SCAN_EXPIRED]);
        }

        return response()->json([
            'status'       => 'allowed',
            'message'      => SCAN_ALLOWED,
            'visitor_name' => $pass->visitor_name,
            'purpose'      => $pass->purpose,
        ]);
    }
}