<?php

namespace App\Http\Controllers;

use App\Models\VisitorPass;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScanController extends Controller
{
    // INDEX 
    public function index()
    {
        $recentLogs = ScanLog::with('pass')
                        ->latest('scanned_at')
                        ->take(10)
                        ->get();

        return view('security.scan', compact('recentLogs'));
    }

    // SCAN
    public function scan(Request $request)
    {
        $now = Carbon::now(APP_TIMEZONE);

        $pass = VisitorPass::where('uuid', $request->uuid)->first();

        if (!$pass) {
            ScanLog::create([
                'uuid'       => $request->uuid,
                'scanner_id' => auth()->id(),
                'result'     => 'invalid',
                'scanned_at' => $now,
            ]);

            return response()->json([
                'status'  => 'invalid',
                'message' => SCAN_INVALID,
                'color'   => 'danger',
            ]);
        }

        if ($pass->status !== PASS_STATUS_APPROVED) {
            ScanLog::create([
                'uuid'       => $request->uuid,
                'scanner_id' => auth()->id(),
                'result'     => 'not_approved',
                'scanned_at' => $now,
            ]);

            return response()->json([
                'status'  => 'not_approved',
                'message' => SCAN_NOT_APPROVED,
                'color'   => 'warning',
            ]);
        }

        $validFrom = Carbon::parse($pass->valid_from, APP_TIMEZONE);
        $validTo   = Carbon::parse($pass->valid_to,   APP_TIMEZONE);

        if ($now->lt($validFrom)) {
            ScanLog::create([
                'uuid'       => $request->uuid,
                'scanner_id' => auth()->id(),
                'result'     => 'not_yet',
                'scanned_at' => $now,
            ]);

            return response()->json([
                'status'  => 'not_yet',
                'message' => SCAN_NOT_YET . '. Valid from ' . $validFrom->format('d M Y h:i A'),
                'color'   => 'warning',
            ]);
        }

        if ($now->gt($validTo)) {
            ScanLog::create([
                'uuid'       => $request->uuid,
                'scanner_id' => auth()->id(),
                'result'     => 'expired',
                'scanned_at' => $now,
            ]);

            return response()->json([
                'status'  => 'expired',
                'message' => SCAN_EXPIRED . ' at ' . $validTo->format('d M Y h:i A'),
                'color'   => 'danger',
            ]);
        }

        ScanLog::create([
            'uuid'       => $request->uuid,
            'scanner_id' => auth()->id(),
            'result'     => 'allowed',
            'scanned_at' => $now,
        ]);

        return response()->json([
            'status'       => 'allowed',
            'message'      => SCAN_ALLOWED,
            'color'        => 'success',
            'visitor_name' => $pass->visitor_name,
            'purpose'      => $pass->purpose,
            'valid_to'     => $validTo->format('d M Y h:i A'),
        ]);
    }
}