<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Customer;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index()
    {
        $followUps = FollowUp::with('customer')->latest()->get();
        return view('followups.index', compact('followUps'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('followups.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'schedule_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        FollowUp::create($request->all());

        return redirect()->route('followups.index')->with('success', 'Follow-up berhasil ditambahkan.');
    }

    public function show(FollowUp $followup)
    {
        return view('followups.show', compact('followup'));
    }

    public function edit(FollowUp $followup)
    {
        $customers = Customer::all();
        return view('followups.edit', compact('followup', 'customers'));
    }

    public function update(Request $request, FollowUp $followup)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'schedule_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $followup->update($request->all());

        return redirect()->route('followups.index')->with('success', 'Follow-up berhasil diperbarui.');
    }

    public function destroy(FollowUp $followup)
    {
        $followup->delete();
        return redirect()->route('followups.index')->with('success', 'Follow-up berhasil dihapus.');
    }
}
