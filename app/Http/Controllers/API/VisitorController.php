<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisitorPass;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
    // MY PASSES
    public function myPasses()
    {
        return VisitorPass::where('user_id', auth()->id())->get();
    }

    // STORE 
    public function store(Request $request)
    {
        $request->validate([
            'visitor_name' => 'required',
            'purpose'      => 'required',
            'valid_from'   => 'required|date',
            'valid_to'     => 'required|date|after:valid_from',
        ]);

        $pass = VisitorPass::create([
            'uuid'         => Str::uuid(),
            'user_id'      => auth()->id(),
            'visitor_name' => $request->visitor_name,
            'purpose'      => $request->purpose,
            'valid_from'   => $request->valid_from,
            'valid_to'     => $request->valid_to,
            'status'       => PASS_STATUS_PENDING,
            'is_delete'    => 0,
        ]);

        return response()->json([
            'message' => PASS_CREATED,
            'data'    => $pass,
        ]);
    }
}