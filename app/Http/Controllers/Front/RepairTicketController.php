<?php


namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\RepairRequest;
use App\Models\RepairTicket;
use Illuminate\Http\Request;

class RepairTicketController extends Controller
{
    public function store(Request $request, RepairRequest $repairRequest)
    {
        $request->validate([
            'description' => 'nullable|string|max:1000',
        ]);

        RepairTicket::create([
            'repair_request_id' => $repairRequest->id,
            'user_id' => auth()->id(),
            'status' => 'in_progress',
            'description' => $request->description,
        ]);

        return back()->with('success', 'Repair ticket created successfully.');
    }

 

    public function history()
{
    $finishedTickets = RepairTicket::with(['repairRequest.listing', 'user'])
    ->where('status', 'finished')
    ->latest()
    ->get();

    return view('front.repair_requests.tickets.history', compact('finishedTickets'));
}

    




}
