<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\RepairRequest;
use Illuminate\Http\Request;
use App\Enums\ListingStatus;

class RepairRequestController extends Controller
{
    /**
     * Créer une demande de réparation pour un listing.
     */
    public function store(Listing $listing, Request $request)
    {
        $user = auth()->user();

        // Vérifie si une demande existe déjà
        $exists = RepairRequest::where('listing_id', $listing->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already requested repair for this listing.');
        }

        RepairRequest::create([
            'listing_id' => $listing->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Repair request sent successfully.');
    }

    /**
     * Liste toutes les demandes.
     */
   public function index()
{
    $user = auth()->user();

    // Récupérer les demandes que l'utilisateur a faites (en tant que client)
    // ou reçues (en tant que propriétaire du listing)
    $repairRequests = \App\Models\RepairRequest::where(function ($query) use ($user) {
            $query->where('user_id', $user->id) // demandes que le client a faites
                  ->orWhereHas('listing', function ($subQuery) use ($user) {
                      $subQuery->where('user_id', $user->id); // demandes reçues (produits appartenant à l'utilisateur)
                  });
        })
        ->where('status', '!=', 'finished') // exclure les terminées
        ->with(['listing', 'user'])
        ->orderByDesc('updated_at')
        ->get();

    return view('front.repair_requests.index', compact('repairRequests'));
}


public function finishedList()
{
    // Liste des réparations terminées
    $finishedRequests = RepairRequest::with(['listing', 'user'])
        ->where('status', 'finished')
        ->latest()
        ->get();

    return view('front.repair_requests.finished', compact('finishedRequests'));
}

public function destroydelete(RepairRequest $repairRequest)
{
    if ($repairRequest->status !== 'pending') {
        return back()->with('error', 'Vous ne pouvez supprimer que les demandes en attente.');
    }

    $repairRequest->delete();

    return back()->with('success', 'Demande supprimée avec succès.');
}


    /**
     * Liste les demandes en attente (pending).
     */
    public function pending()
    {
        $repairRequests = RepairRequest::with(['listing', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('front.repair_requests.pending', compact('repairRequests'));
    }

    /**
     * Liste les demandes acceptées (produits à réparer).
     */
    public function accepted()
    {
        $repairRequests = RepairRequest::with(['listing', 'user'])
            ->where('status', 'accepted')
            ->latest()
            ->get();

        return view('front.repair_requests.accepted', compact('repairRequests'));
    }

    /**
     * Affiche les détails d’une demande.
     */
    public function show(RepairRequest $repairRequest)
    {
        $repairRequest->load(['listing', 'user']);
        return view('front.repair_requests.show', compact('repairRequest'));
    }

    /**
     * Accepter une demande.
     */
    public function accept(RepairRequest $repairRequest)
    {
        $repairRequest->update(['status' => 'accepted']);

        // Mettre le produit à l'état 'needs_repair'
        $listing = $repairRequest->listing;
        if ($listing) {
            $listing->update(['status' => ListingStatus::NEEDS_REPAIR]);
        }

        return back()->with('success', 'Demande acceptée. Produit marqué "Needs Repair".');
    }

    /**
     * Refuser une demande (supprimer seulement la demande).
     */
    public function reject(RepairRequest $repairRequest)
    {
        $repairRequest->delete();
        return back()->with('success', 'Demande refusée et supprimée.');
    }

    /**
     * Commencer la réparation (produit en cours).
     */
    public function startRepair(Listing $listing)
    {
        $listing->update(['status' => ListingStatus::IN_PROGRESS]);
        return back()->with('success', 'Produit en cours de réparation.');
    }

    /**
     * Terminer la réparation (produit fini).
     */
    public function finishRepair(Listing $listing)
    {
        $listing->update(['status' => ListingStatus::FINISHED]);
        return back()->with('success', 'Produit réparé avec succès.');
    }

    /**
     * Supprimer une demande uniquement si elle est pending ou refusée.
     */
    public function deleteRequest(RepairRequest $repairRequest)
    {
        if ($repairRequest->status === 'pending' || $repairRequest->status === 'rejected') {
            $repairRequest->delete();
            return back()->with('success', 'Demande supprimée.');
        }

        return back()->with('error', 'Impossible de supprimer cette demande car elle a déjà été acceptée.');
    }



public function edit(RepairRequest $repairRequest)
{
    // On ne peut modifier que si la demande est acceptée et en cours
    if (!in_array($repairRequest->status, ['accepted', 'in_progress'])) {
        return redirect()->route('repair.requests.index')
            ->with('error', 'Vous ne pouvez pas modifier cette demande.');
    }

    return view('front.repair_requests.listAttente.edit', ['request' => $repairRequest]);
}

public function update(Request $request, RepairRequest $repairRequest)
{
    $request->validate([
        'description' => 'nullable|string|max:1000',
        'status' => 'required|in:in_progress,finished',
    ]);

    $repairRequest->update([
        'description' => $request->description,
        'status' => $request->status,
    ]);

    // Si le statut change sur finished, mettre à jour le produit
    if ($request->status === 'finished') {
        $repairRequest->listing->update(['status' => 'completed']); // ou autre statut
    }

    return redirect()->route('repair.requests.index')
                     ->with('success', 'Demande mise à jour avec succès.');
}


public function destroy(RepairRequest $repairRequest)
{
    // Vérifie si la demande n'est pas encore en cours ou terminée
    if (in_array($repairRequest->status, ['in_progress', 'finished'])) {
        return back()->with('error', 'Cannot delete a request that is in progress or finished.');
    }

    $repairRequest->delete();

    return back()->with('success', 'Repair request deleted successfully.');
}


public function updateStatus(Request $request, $id)
{
    $repairRequest = RepairRequest::findOrFail($id);

    $validated = $request->validate([
        'status' => 'required|in:accepted,rejected,in_progress,finished',
    ]);

    $repairRequest->update(['status' => $validated['status']]);

    // Si accepté → changer le statut du produit
    if ($validated['status'] === 'accepted') {
        $repairRequest->listing->update(['status' => 'needs_repair']);
    }

    // Si rejeté → marquer le produit comme disponible
    if ($validated['status'] === 'rejected') {
        $repairRequest->listing->update(['status' => 'available']);
    }

    return back()->with('success', 'Le statut de la demande a été mis à jour avec succès.');
}

public function updatedemande(Request $request, RepairRequest $repairRequest) 
{
    // Validation des champs
    $request->validate([
        'description' => 'nullable|string|max:1000',
        'status' => 'required|in:pending,in_progress,finished',
    ]);

    // Mise à jour de la demande
    $repairRequest->update([
        'description' => $request->description,
        'status' => $request->status,
    ]);

    // Mettre à jour le statut du produit en fonction de la demande
    switch ($request->status) {
        case 'finished':
            $repairRequest->listing->update(['status' => 'completed']);
            break;

        case 'in_progress':
            $repairRequest->listing->update(['status' => 'in_progress']);
            break;

        case 'pending':
            $repairRequest->listing->update(['status' => 'needs_repair']);
            break;
    }

    // Redirection avec message de succès
    return redirect()->route('repair.requests.index')
                     ->with('success', 'Demande mise à jour avec succès.');
}


}
