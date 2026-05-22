<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisitorPass;
use Illuminate\Support\Str;

class VisitorController extends Controller
{
    // INDEX 
    public function index()
    {
        $passes = VisitorPass::where('user_id', auth()->id())
                    ->latest()
                    ->get();

        return view('visitor.index', compact('passes'));
    }

    // CREATE 
    public function create()
    {
        return view('visitor.create');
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

        VisitorPass::create([
            'uuid'         => Str::uuid(),
            'user_id'      => auth()->id(),
            'visitor_name' => $request->visitor_name,
            'purpose'      => $request->purpose,
            'valid_from'   => $request->valid_from,
            'valid_to'     => $request->valid_to,
            'status'       => PASS_STATUS_PENDING,
            'is_delete'    => 0,
        ]);

        return redirect()->route('visitor.index')->with('success', PASS_CREATED);
    }

    // SHOW - display QR code for an approved pass
    public function show($id)
    {
        $pass = VisitorPass::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->where('status', PASS_STATUS_APPROVED)
                    ->firstOrFail();

        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)
                    ->format('svg')
                    ->generate($pass->uuid);

        return view('visitor.show', compact('pass', 'qrCode'));
    }

    // ADMIN - list all pending passes for admin review
    public function admin()
    {
        $passes = VisitorPass::with('user')
                    ->where('status', PASS_STATUS_PENDING)
                    ->latest()
                    ->get();

        return view('admin.passes', compact('passes'));
    }

    // APPROVE - admin approves a visitor pass
    public function approve($id)
    {
        VisitorPass::findOrFail($id)->update(['status' => PASS_STATUS_APPROVED]);

        return back()->with('success', PASS_APPROVED);
    }

    // REJECT - admin rejects a visitor pass
    public function reject($id)
    {
        VisitorPass::findOrFail($id)->update(['status' => PASS_STATUS_REJECTED]);

        return back()->with('success', PASS_REJECTED);
    }
}