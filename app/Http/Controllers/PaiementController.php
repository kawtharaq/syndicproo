<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Charge;
use App\Models\Occupant;
use App\Models\Immeuble;
use App\Models\Appartement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaiementController extends Controller
{
    private function updateStatuts()
    {
        // Corriger les charges déjà payées
        Charge::where('statut', '!=', 'payée')->get()->each(function($charge) {
            $totalPaye = $charge->paiements()->sum('montant');
            if ($totalPaye >= $charge->montant) {
                $charge->update(['statut' => 'payée']);
            }
        });

        $aujourd_hui = Carbon::now();
        $jour        = $aujourd_hui->day;

        // Mois actuel — 1-15 → en attente | 16+ → impayée
        Charge::where('statut', '!=', 'payée')
              ->whereYear('mois', $aujourd_hui->year)
              ->whereMonth('mois', $aujourd_hui->month)
              ->each(function($charge) use ($jour) {
                  $nouveauStatut = $jour <= 15 ? 'en attente' : 'impayée';
                  if ($charge->statut !== $nouveauStatut) {
                      $charge->update(['statut' => $nouveauStatut]);
                  }
              });

        // Mois passés → impayée
        Charge::where('statut', '!=', 'payée')
              ->where('mois', '<', Carbon::now()->startOfMonth())
              ->update(['statut' => 'impayée']);
    }

    public function index(Request $request)
    {
        $this->updateStatuts();

        $villes            = Immeuble::villes();
        $immeubles         = Immeuble::all();
        $appartementsListe = Appartement::with('immeuble')->get();

        $query = Appartement::with([
            'immeuble',
            'occupants',
            'charges' => fn($q) => $q->orderByDesc('mois'),
            'charges.paiements'
        ])->whereHas('charges');

        if ($request->ville) {
            $query->whereHas('immeuble', fn($q) => $q->where('ville', $request->ville));
        }
        if ($request->immeuble_id) {
            $query->where('immeuble_id', $request->immeuble_id);
        }
        if ($request->appartement_id) {
            $query->where('id', $request->appartement_id);
        }

        $appartements  = $query->get();
        $totalEncaisse = Paiement::whereYear('date_paiement', now()->year)
                                  ->whereMonth('date_paiement', now()->month)
                                  ->sum('montant');

        return view('paiements.index', compact(
            'villes', 'immeubles', 'appartementsListe',
            'appartements', 'totalEncaisse'
        ));
    }

    public function create(Request $request)
    {
        $charges        = Charge::with('appartement.immeuble')
                                 ->whereIn('statut', ['en attente', 'impayée'])
                                 ->get();
        $occupants      = Occupant::with('appartement')->get();
        $selectedCharge = $request->charge_id;

        $occupantCharge = null;
        if ($selectedCharge) {
            $charge         = Charge::with('appartement.occupants')->find($selectedCharge);
            $occupantCharge = $charge?->appartement?->occupants?->first();
        }

        return view('paiements.create', compact(
            'charges', 'occupants', 'selectedCharge', 'occupantCharge'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'charge_id'     => 'required|exists:charges,id',
            'occupant_id'   => 'required|exists:occupants,id',
            'date_paiement' => 'required|date',
            'montant'       => 'required|numeric|min:0.01',
            'mode'          => 'nullable|in:espèces,virement,chèque',
        ]);

        $charge   = Charge::find($request->charge_id);
        $dejaPaye = $charge->paiements()->sum('montant');
        $resteDu  = $charge->montant - $dejaPaye;

        if ($request->montant > $resteDu) {
            return back()->withErrors([
                'montant' => "Le montant ({$request->montant} MAD) dépasse le reste dû ({$resteDu} MAD)."
            ])->withInput();
        }

        Paiement::create($request->all());

        $totalPaye = $charge->paiements()->sum('montant') + $request->montant;
        if ($totalPaye >= $charge->montant) {
            $charge->update(['statut' => 'payée']);
        }

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement enregistré avec succès !');
    }

    public function payerVite(Request $request, Charge $charge)
    {
        $request->validate([
            'montant'       => 'required|numeric|min:0.01',
            'mode'          => 'required|in:espèces,virement,chèque',
            'date_paiement' => 'required|date',
        ]);

        $occupant = $charge->appartement->occupants()->first();

        if (!$occupant) {
            return back()->with('error', 'Aucun occupant trouvé pour cet appartement !');
        }

        $dejaPaye = $charge->paiements()->sum('montant');
        $resteDu  = $charge->montant - $dejaPaye;

        if ($request->montant > $resteDu) {
            return back()->with('error', "Le montant dépasse le reste dû ({$resteDu} MAD) !");
        }

        Paiement::create([
            'charge_id'     => $charge->id,
            'occupant_id'   => $occupant->id,
            'date_paiement' => $request->date_paiement,
            'montant'       => $request->montant,
            'mode'          => $request->mode,
        ]);

        $totalPaye = $charge->paiements()->sum('montant');
        if ($totalPaye >= $charge->montant) {
            $charge->update(['statut' => 'payée']);
        }

        return back()->with('success', "Paiement enregistré pour appart. {$charge->appartement->numero} !");
    }

    public function show(Paiement $paiement)
    {
        $paiement->load('charge.appartement.immeuble', 'occupant');
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        $charges   = Charge::with('appartement.immeuble')->get();
        $occupants = Occupant::with('appartement')->get();
        return view('paiements.edit', compact('paiement', 'charges', 'occupants'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'charge_id'     => 'required|exists:charges,id',
            'occupant_id'   => 'required|exists:occupants,id',
            'date_paiement' => 'required|date',
            'montant'       => 'required|numeric|min:0.01',
            'mode'          => 'nullable|in:espèces,virement,chèque',
        ]);

        $paiement->update($request->all());

        $charge    = Charge::find($request->charge_id);
        $totalPaye = $charge->paiements()->sum('montant');
        $statut    = $totalPaye >= $charge->montant ? 'payée' : 'en attente';
        $charge->update(['statut' => $statut]);

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement modifié avec succès !');
    }

    public function destroy(Paiement $paiement)
    {
        $charge = $paiement->charge;
        $paiement->delete();

        $totalPaye = $charge->paiements()->sum('montant');
        if ($totalPaye < $charge->montant) {
            $charge->update(['statut' => 'en attente']);
        }

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement supprimé !');
    }
}