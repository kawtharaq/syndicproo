@extends('layouts.app')
@section('title', 'Paiements')
@section('breadcrumb', 'Accueil / Paiements')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-400">
        <p class="text-xs text-gray-400">Total encaissé ce mois</p>
        <p class="text-2xl font-bold text-green-600 whitespace-nowrap">{{ number_format($totalEncaisse, 2) }} MAD</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-400">
        <p class="text-xs text-gray-400">Appartements suivis</p>
        <p class="text-2xl font-bold text-blue-600">{{ $appartements->count() }}</p>
    </div>
</div>

{{-- Filtres --}}
<form method="GET" action="{{ route('paiements.index') }}"
      class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-xs text-gray-500 mb-1">Ville</label>
        <select name="ville" id="filtreVille"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">— Toutes —</option>
            @foreach($villes as $ville)
                <option value="{{ $ville }}" {{ request('ville') == $ville ? 'selected' : '' }}>{{ $ville }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">Immeuble</label>
        <select name="immeuble_id" id="filtreImmeuble"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">— Tous —</option>
            @foreach($immeubles as $imm)
                <option value="{{ $imm->id }}" data-ville="{{ $imm->ville }}"
                        {{ request('immeuble_id') == $imm->id ? 'selected' : '' }}>
                    {{ $imm->nom }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">Appartement</label>
        <select name="appartement_id" id="filtreAppart"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">— Tous —</option>
            @foreach($appartementsListe as $ap)
                <option value="{{ $ap->id }}" data-immeuble="{{ $ap->immeuble_id }}"
                        {{ request('appartement_id') == $ap->id ? 'selected' : '' }}>
                    Appart. {{ $ap->numero }} — {{ $ap->immeuble->nom }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
        <i class="fas fa-filter mr-1"></i> Filtrer
    </button>
    <a href="{{ route('paiements.index') }}"
       class="text-gray-400 hover:text-gray-600 text-sm py-2">Réinitialiser</a>
</form>

{{-- Table --}}
<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 text-gray-500 font-medium">Appartement</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium col-optional">Immeuble</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium col-optional">Ville</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium">Occupant</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium">Montant</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium col-optional">Payé</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium col-optional">Reste</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium">Statut</th>
                <th class="text-left px-4 py-3 text-gray-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($appartements as $appart)
            @php
                $occupant       = $appart->occupants->first();
                $derniereCharge = $appart->charges->first();
            @endphp
            @if($derniereCharge)
            @php
                $totalPaye = $derniereCharge->paiements->sum('montant');
                $reste     = $derniereCharge->montant - $totalPaye;
            @endphp
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-4 font-bold text-gray-800">{{ $appart->numero }}</td>
                <td class="px-4 py-4 text-gray-600 col-optional">{{ $appart->immeuble->nom }}</td>
                <td class="px-4 py-4 col-optional">
                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-full text-xs">
                        {{ $appart->immeuble->ville }}
                    </span>
                </td>
                <td class="px-4 py-4 text-gray-700">{{ $occupant ? $occupant->nom : '—' }}</td>
                <td class="px-4 py-4 font-semibold text-gray-800 whitespace-nowrap">
                    {{ number_format($derniereCharge->montant, 2) }} MAD
                </td>
                <td class="px-4 py-4 text-green-600 font-semibold whitespace-nowrap col-optional">
                    {{ number_format($totalPaye, 2) }} MAD
                </td>
                <td class="px-4 py-4 whitespace-nowrap col-optional {{ $reste > 0 ? 'text-red-600 font-semibold' : 'text-gray-400' }}">
                    {{ number_format($reste, 2) }} MAD
                </td>
                <td class="px-4 py-4">
                    @if($derniereCharge->statut === 'payée')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap">✓ Payée</span>
                    @elseif($derniereCharge->statut === 'impayée')
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap">⚠ Impayée</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap">⏳ En attente</span>
                    @endif
                </td>
                <td class="px-4 py-4">
                    <div class="flex items-center gap-2">
                        {{-- Bouton Payer — katban swa en attente swa impayée --}}
                        @if($derniereCharge->statut !== 'payée')
                        <button onclick="openModal({{ $derniereCharge->id }}, {{ $derniereCharge->montant }}, {{ $totalPaye }}, '{{ $derniereCharge->mois->format('m/Y') }}', '{{ $appart->numero }}')"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs transition whitespace-nowrap">
                            <i class="fas fa-check mr-1"></i>Payer
                        </button>
                        @endif
                        <a href="{{ route('charges.edit', $derniereCharge) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-xs transition whitespace-nowrap">
                            <i class="fas fa-edit mr-1"></i>Modifier
                        </a>
                    </div>
                </td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="9" class="px-6 py-8 text-center text-gray-400">
                    <i class="fas fa-money-bill-wave text-4xl mb-2 block"></i>
                    Aucun appartement trouvé.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Payer --}}
<div id="modalPayer" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-800 mb-1" id="modalTitle"></h3>
        <p class="text-sm text-gray-500 mb-4" id="modalSubtitle"></p>

        <form id="formPayer" method="POST" class="space-y-4">
            @csrf

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Montant total :</span>
                    <span class="font-semibold" id="modalMontantTotal"></span>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-gray-600">Déjà payé :</span>
                    <span class="text-green-600 font-semibold" id="modalDejaPayé"></span>
                </div>
                <div class="flex justify-between mt-1 border-t border-yellow-200 pt-1">
                    <span class="text-gray-700 font-semibold">Reste à payer :</span>
                    <span class="text-red-600 font-bold" id="modalReste"></span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Montant (MAD) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="montant" id="modalMontantInput"
                       step="0.01"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" name="date_paiement" value="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mode</label>
                    <select name="mode"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-400">
                        <option value="espèces">💵 Espèces</option>
                        <option value="virement">🏦 Virement</option>
                        <option value="chèque">📝 Chèque</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition font-semibold">
                    <i class="fas fa-check mr-1"></i> Confirmer
                </button>
                <button type="button" onclick="closeModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg transition">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('filtreVille').addEventListener('change', function() {
    const ville = this.value;
    document.getElementById('filtreImmeuble').querySelectorAll('option').forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!ville || opt.dataset.ville === ville) ? '' : 'none';
    });
    document.getElementById('filtreImmeuble').value = '';
    document.getElementById('filtreAppart').value = '';
});

document.getElementById('filtreImmeuble').addEventListener('change', function() {
    const immId = this.value;
    document.getElementById('filtreAppart').querySelectorAll('option').forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!immId || opt.dataset.immeuble === immId) ? '' : 'none';
    });
    document.getElementById('filtreAppart').value = '';
});

function openModal(chargeId, montantTotal, dejaPayé, mois, appart) {
    const reste = montantTotal - dejaPayé;

    document.getElementById('modalTitle').textContent    = 'Payer — Appart. ' + appart;
    document.getElementById('modalSubtitle').textContent = 'Charge du mois ' + mois;
    document.getElementById('modalMontantTotal').textContent = montantTotal.toFixed(2) + ' MAD';
    document.getElementById('modalDejaPayé').textContent    = dejaPayé.toFixed(2) + ' MAD';
    document.getElementById('modalReste').textContent       = reste.toFixed(2) + ' MAD';

    const input = document.getElementById('modalMontantInput');
    input.value = reste.toFixed(2);
    input.min   = '0.01';
    input.max   = montantTotal.toFixed(2);

    document.getElementById('formPayer').action = '/paiements/' + chargeId + '/payer-vite';

    const modal = document.getElementById('modalPayer');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('modalPayer');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('modalPayer').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

@endsection