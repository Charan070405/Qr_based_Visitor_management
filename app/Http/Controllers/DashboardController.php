<?php

namespace App\Http\Controllers;

use App\Models\VisitorPass;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $now    = Carbon::now(APP_TIMEZONE);

        $base = fn() => VisitorPass::where('user_id', $userId);

        return view('dashboard', [
            'totalPasses'    => $base()->count(),

            'pendingPasses'  => $base()
                                    ->where('status', PASS_STATUS_PENDING)
                                    ->count(),

            'activePasses'   => $base()
                                    ->where('status', PASS_STATUS_APPROVED)
                                    ->where('valid_from', '<=', $now)
                                    ->where('valid_to',   '>=', $now)
                                    ->count(),

            'expiredPasses'  => $base()
                                    ->where('valid_to', '<', $now)
                                    ->count(),

            'recentPasses'   => $base()
                                    ->latest()
                                    ->take(5)
                                    ->get(),

            'upcomingPasses' => $base()
                                    ->where('status', PASS_STATUS_APPROVED)
                                    ->where('valid_from', '>', $now)
                                    ->orderBy('valid_from')
                                    ->take(5)
                                    ->get(),
        ]);
    }
}