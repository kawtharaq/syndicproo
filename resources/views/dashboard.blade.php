@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Accueil / Dashboard')

@section('content')

{{-- ===================== FILTRE ===================== --}}
<div class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap items-end gap-3">

    <div class="flex flex-col gap-1">
        <label class="text-xs text-gray-500 font-medium">Ville</label>
        <select id="sel-ville" onchange="onVille()"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 min-w-[150px]">
            <option value="">Toutes les villes</option>
            @foreach($villes as $ville)
                <option value="{{ $ville }}" {{ request('ville') == $ville ? 'selected' : '' }}>
                    {{ $ville }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <label class="text-xs text-gray-500 font-medium">Immeuble</label>
        <select id="sel-immeuble" onchange="onImmeuble()"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 min-w-[180px] disabled:opacity-40"
            {{ !request('ville') ? 'disabled' : '' }}>
            <option value="">Tous les immeubles</option>
            @foreach($immeubles as $imm)
                <option value="{{ $imm->id }}" {{ request('immeuble_id') == $imm->id ? 'selected' : '' }}>
                    {{ $imm->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <label class="text-xs text-gray-500 font-medium">Appartement</label>
        <select id="sel-appart" onchange="onAppart()"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 min-w-[160px] disabled:opacity-40"
            {{ !request('immeuble_id') ? 'disabled' : '' }}>
            <option value="">Tous les appartements</option>
            @foreach($apparts as $ap)
                <option value="{{ $ap->id }}" {{ request('appartement_id') == $ap->id ? 'selected' : '' }}>
                    {{ $ap->numero }}
                </option>
            @endforeach
        </select>
    </div>

    <button onclick="resetFilter()"
        class="flex items-center gap-1 px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition">
        <i class="fas fa-times text-xs"></i> Réinitialiser
    </button>

    @if(request('ville') || request('immeuble_id') || request('appartement_id'))
    <div class="ml-auto text-xs text-gray-400 self-center">
        Filtré :
        @if(request('ville')) <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded">{{ request('ville') }}</span> @endif
        @if(request('immeuble_id')) <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded">{{ $immeubles->firstWhere('id', request('immeuble_id'))?->nom }}</span> @endif
        @if(request('appartement_id')) <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded">Appt {{ $apparts->firstWhere('id', request('appartement_id'))?->numero }}</span> @endif
    </div>
    @endif

</div>

{{-- ===================== STATS CARDS ===================== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm">Immeubles</p>
        <p class="text-3xl font-bold text-blue-600">{{ $totalImmeubles }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm">Appartements occupés</p>
        <p class="text-3xl font-bold text-green-600">{{ $totalOccupes }} / {{ $totalAppartements }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <p class="text-gray-500 text-sm">Charges ce mois</p>
        <p class="text-3xl font-bold text-yellow-600">{{ number_format($totalCharges, 2) }} MAD</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">
        <p class="text-gray-500 text-sm">Paiements encaissés</p>
        <p class="text-3xl font-bold text-purple-600">{{ number_format($totalPaiements, 2) }} MAD</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">
        <p class="text-gray-500 text-sm">Impayés ce mois</p>
        <p class="text-3xl font-bold text-red-600">{{ number_format($totalImpayes, 2) }} MAD</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-orange-500">
        <p class="text-gray-500 text-sm">Dépenses ce mois</p>
        <p class="text-3xl font-bold text-orange-600">{{ number_format($totalDepenses, 2) }} MAD</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 {{ $solde >= 0 ? 'border-green-500' : 'border-red-500' }} col-span-2">
        <p class="text-gray-500 text-sm">Solde disponible</p>
        <p class="text-3xl font-bold {{ $solde >= 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ number_format($solde, 2) }} MAD
        </p>
    </div>

</div>

{{-- ===================== TABLES ===================== --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">
            <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>Derniers paiements
        </h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-3 py-2 text-gray-500">Occupant</th>
                    <th class="text-left px-3 py-2 text-gray-500">Appart.</th>
                    <th class="text-left px-3 py-2 text-gray-500">Montant</th>
                    <th class="text-left px-3 py-2 text-gray-500">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($derniersPaiements as $p)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">{{ $p->occupant->nom ?? '—' }}</td>
                    <td class="px-3 py-2">{{ $p->charge->appartement->numero ?? '—' }}</td>
                    <td class="px-3 py-2 font-semibold text-green-600">{{ number_format($p->montant, 2) }} MAD</td>
                    <td class="px-3 py-2 text-gray-400">{{ $p->date_paiement->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-3 py-4 text-center text-gray-400">Aucun paiement ce mois</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">
            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Impayés en retard
        </h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-3 py-2 text-gray-500">Appartement</th>
                    <th class="text-left px-3 py-2 text-gray-500">Mois</th>
                    <th class="text-left px-3 py-2 text-gray-500">Montant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($occupantsEnRetard as $c)
                <tr class="hover:bg-red-50">
                    <td class="px-3 py-2">{{ $c->appartement->numero ?? '—' }}</td>
                    <td class="px-3 py-2">{{ $c->mois->format('m/Y') }}</td>
                    <td class="px-3 py-2 font-semibold text-red-600">{{ number_format($c->montant, 2) }} MAD</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-3 py-4 text-center text-gray-400">
                        <i class="fas fa-check-circle text-green-400"></i> Aucun retard 🎉
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- ===================== JAVASCRIPT ===================== --}}
<script>
function buildUrl(params) {
    const url = new URL(window.location.href);
    Object.keys(params).forEach(k => {
        if (params[k]) url.searchParams.set(k, params[k]);
        else url.searchParams.delete(k);
    });
    return url.toString();
}

function onVille() {
    const ville = document.getElementById('sel-ville').value;
    // Reset immeubles + apparts
    const selImm = document.getElementById('sel-immeuble');
    const selAp  = document.getElementById('sel-appart');

    selImm.innerHTML = '<option value="">Tous les immeubles</option>';
    selImm.disabled  = !ville;
    selAp.innerHTML  = '<option value="">Tous les appartements</option>';
    selAp.disabled   = true;

    if (ville) {
        fetch(`/dashboard/immeubles?ville=${encodeURIComponent(ville)}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(imm => {
                    const o = document.createElement('option');
                    o.value = imm.id; o.textContent = imm.nom;
                    selImm.appendChild(o);
                });
            });
    }

    window.location = buildUrl({ ville, immeuble_id: '', appartement_id: '' });
}

function onImmeuble() {
    const ville      = document.getElementById('sel-ville').value;
    const immeuble_id = document.getElementById('sel-immeuble').value;
    const selAp      = document.getElementById('sel-appart');

    selAp.innerHTML = '<option value="">Tous les appartements</option>';
    selAp.disabled  = !immeuble_id;

    if (immeuble_id) {
        fetch(`/dashboard/appartements?immeuble_id=${immeuble_id}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(ap => {
                    const o = document.createElement('option');
                    o.value = ap.id; o.textContent = ap.numero;
                    selAp.appendChild(o);
                });
            });
    }

    window.location = buildUrl({ ville, immeuble_id, appartement_id: '' });
}

function onAppart() {
    const ville         = document.getElementById('sel-ville').value;
    const immeuble_id   = document.getElementById('sel-immeuble').value;
    const appartement_id = document.getElementById('sel-appart').value;
    window.location = buildUrl({ ville, immeuble_id, appartement_id });
}

function resetFilter() {
    window.location = '{{ route("dashboard") }}';
}
</script>

@endsection