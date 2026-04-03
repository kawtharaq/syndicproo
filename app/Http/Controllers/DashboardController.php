<?php

namespace App\Http\Controllers;

use App\Models\Immeuble;
use App\Models\Appartement;
use App\Models\Charge;
use App\Models\Paiement;
use App\Models\Depense;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $villes    = Immeuble::villes();
        $immeubles = collect();
        $apparts   = collect();

        // Pour peupler les selects selon ville choisie
        if ($request->ville) {
            $immeubles = Immeuble::where('ville', $request->ville)
                                 ->orderBy('nom')
                                 ->get(['id', 'nom']);
        }
        if ($request->immeuble_id) {
            $apparts = Appartement::where('immeuble_id', $request->immeuble_id)
                                  ->orderBy('numero')
                                  ->get(['id', 'numero']);
        }

        $stats = $this->getStats($request);

        $derniersPaiements = $this->getDerniersPaiements($request);
        $occupantsEnRetard = $this->getOccupantsEnRetard($request);

        return view('dashboard', array_merge($stats, compact(
            'villes', 'immeubles', 'apparts',
            'derniersPaiements', 'occupantsEnRetard'
        )));
    }

    // AJAX — charger immeubles par ville
    public function getImmeubles(Request $request)
    {
        $immeubles = Immeuble::where('ville', $request->ville)
                             ->orderBy('nom')
                             ->get(['id', 'nom']);
        return response()->json($immeubles);
    }

    // AJAX — charger appartements par immeuble
    public function getAppartements(Request $request)
    {
        $apparts = Appartement::where('immeuble_id', $request->immeuble_id)
                              ->orderBy('numero')
                              ->get(['id', 'numero']);
        return response()->json($apparts);
    }

    // AJAX — recharger les stats selon filtre
    public function getStats(Request $request)
    {
        // Construction du scope appartements
        $apptIds = Appartement::query();

        if ($request->appartement_id) {
            $apptIds->where('id', $request->appartement_id);
        } elseif ($request->immeuble_id) {
            $apptIds->where('immeuble_id', $request->immeuble_id);
        } elseif ($request->ville) {
            $apptIds->whereHas('immeuble', fn($q) => $q->where('ville', $request->ville));
        }

        $apptIdsList = $apptIds->pluck('id');

        // Immeubles concernés
        if ($request->appartement_id) {
            $totalImmeubles = Appartement::where('id', $request->appartement_id)
                                         ->distinct('immeuble_id')->count('immeuble_id');
        } elseif ($request->immeuble_id) {
            $totalImmeubles = 1;
        } elseif ($request->ville) {
            $totalImmeubles = Immeuble::where('ville', $request->ville)->count();
        } else {
            $totalImmeubles = Immeuble::count();
        }

        $totalAppartements = $apptIds->count();
        $totalOccupes      = (clone $apptIds)->where('statut', 'occupé')->count();

        $totalCharges = Charge::whereIn('appartement_id', $apptIdsList)
                              ->whereYear('mois', now()->year)
                              ->whereMonth('mois', now()->month)
                              ->sum('montant');

        $totalPaiements = Paiement::whereHas('charge', fn($q) => $q->whereIn('appartement_id', $apptIdsList))
                                  ->whereYear('date_paiement', now()->year)
                                  ->whereMonth('date_paiement', now()->month)
                                  ->sum('montant');

        $totalImpayes = Charge::whereIn('appartement_id', $apptIdsList)
                              ->where('statut', '!=', 'payée')
                              ->whereYear('mois', now()->year)
                              ->whereMonth('mois', now()->month)
                              ->sum('montant');

        // Dépenses : scope par immeuble
        $immIds = Appartement::whereIn('id', $apptIdsList)->distinct()->pluck('immeuble_id');
        $totalDepenses = Depense::whereIn('immeuble_id', $immIds)
                                ->whereYear('date', now()->year)
                                ->whereMonth('date', now()->month)
                                ->sum('montant');

        $solde = $totalPaiements - $totalDepenses;

        return compact(
            'totalImmeubles', 'totalAppartements', 'totalOccupes',
            'totalCharges', 'totalPaiements', 'totalImpayes',
            'totalDepenses', 'solde'
        );
    }

    private function getDerniersPaiements(Request $request)
    {
        $query = Paiement::with(['occupant', 'charge.appartement'])->latest();

        if ($request->appartement_id) {
            $query->whereHas('charge', fn($q) => $q->where('appartement_id', $request->appartement_id));
        } elseif ($request->immeuble_id) {
            $query->whereHas('charge.appartement', fn($q) => $q->where('immeuble_id', $request->immeuble_id));
        } elseif ($request->ville) {
            $query->whereHas('charge.appartement.immeuble', fn($q) => $q->where('ville', $request->ville));
        }

        return $query->take(5)->get();
    }

    private function getOccupantsEnRetard(Request $request)
    {
        $query = Charge::with(['appartement.occupants'])->where('statut', 'en retard');

        if ($request->appartement_id) {
            $query->where('appartement_id', $request->appartement_id);
        } elseif ($request->immeuble_id) {
            $query->whereHas('appartement', fn($q) => $q->where('immeuble_id', $request->immeuble_id));
        } elseif ($request->ville) {
            $query->whereHas('appartement.immeuble', fn($q) => $q->where('ville', $request->ville));
        }

        return $query->get();
    }
}