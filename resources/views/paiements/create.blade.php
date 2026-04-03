@extends('layouts.app')
@section('title', 'Enregistrer un paiement')
@section('breadcrumb', 'Accueil / Paiements / Enregistrer')

@section('content')

{{-- ===== FILTRE ===== --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">
        <i class="fas fa-filter text-blue-400 mr-2"></i>Filtrer les appartements
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Ville</label>
            <div class="relative">
                <select id="filtre_ville"
                        class="w-full appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    <option value="">— Toutes les villes —</option>
                    @foreach($villes as $ville)
                        <option value="{{ $ville }}">{{ $ville }}</option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-gray-400 text-xs pointer-events-none"></i>
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Immeuble</label>
            <div class="relative">
                <select id="filtre_immeuble" disabled
                        class="w-full appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <option value="">— Sélectionner —</option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-gray-400 text-xs pointer-events-none"></i>
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Appartement</label>
            <div class="relative">
                <select id="filtre_appartement" disabled
                        class="w-full appearance-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <option value="">— Sélectionner —</option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-gray-400 text-xs pointer-events-none"></i>
            </div>
        </div>

    </div>
</div>

{{-- ===== TABLEAU APPARTEMENTS ===== --}}
<div id="tableau_section" class="hidden bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-building text-blue-600 text-sm"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 text-sm" id="tableau_titre"></h3>
                <p class="text-xs text-gray-400" id="tableau_count"></p>
            </div>
        </div>
        <div class="flex gap-2 text-xs">
            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Payé
            </span>
            <span class="inline-flex items-center gap-1 bg-orange-100 text-orange-700 px-2 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> En attente
            </span>
            <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Non payé
            </span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-3 text-left font-medium">Appartement</th>
                    <th class="px-6 py-3 text-left font-medium">Occupant</th>
                    <th class="px-6 py-3 text-left font-medium">Montant (MAD)</th>
                    <th class="px-6 py-3 text-left font-medium">Statut</th>
                    <th class="px-6 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody id="tableau_body" class="divide-y divide-gray-50"></tbody>
        </table>
    </div>
</div>

{{-- ===== FORMULAIRE PAIEMENT ===== --}}
<div id="form_section" class="hidden bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- Header form --}}
    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-green-100 flex items-center gap-3">
        <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-money-bill-wave text-green-600"></i>
        </div>
        <div>
            <h3 class="font-semibold text-gray-800">Enregistrer un paiement</h3>
            <p class="text-xs text-gray-500" id="form_appart_label"></p>
        </div>
    </div>

    <div class="p-6">

        {{-- Info charge --}}
        <div id="info_charge" class="hidden mb-5 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
            <div class="flex items-center gap-2 text-blue-700 text-sm">
                <i class="fas fa-info-circle"></i>
                <span id="info_charge_text"></span>
            </div>
        </div>

        <form action="{{ route('paiements.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="charge_id"   id="f_charge_id">
            <input type="hidden" name="occupant_id" id="f_occupant_id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Montant --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Montant (MAD) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-gray-400 font-medium text-sm">MAD</span>
                        <input type="number" name="montant" id="f_montant"
                               value="{{ old('montant') }}"
                               step="0.01" min="0.01"
                               class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-14 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent @error('montant') border-red-400 @enderror"
                               placeholder="0.00">
                    </div>
                    @error('montant')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Date --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Date de paiement <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_paiement"
                           value="{{ old('date_paiement', date('Y-m-d')) }}"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent @error('date_paiement') border-red-400 @enderror">
                    @error('date_paiement')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Mode --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mode de paiement</label>
                <div class="grid grid-cols-3 gap-3">
                    <label class="mode-option cursor-pointer">
                        <input type="radio" name="mode" value="espèces" class="hidden peer" {{ old('mode') == 'espèces' ? 'checked' : '' }}>
                        <div class="flex items-center gap-2 border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-600 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 transition hover:border-gray-300">
                            <span>💵</span> Espèces
                        </div>
                    </label>
                    <label class="mode-option cursor-pointer">
                        <input type="radio" name="mode" value="virement" class="hidden peer" {{ old('mode') == 'virement' ? 'checked' : '' }}>
                        <div class="flex items-center gap-2 border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-600 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 transition hover:border-gray-300">
                            <span>🏦</span> Virement
                        </div>
                    </label>
                    <label class="mode-option cursor-pointer">
                        <input type="radio" name="mode" value="chèque" class="hidden peer" {{ old('mode') == 'chèque' ? 'checked' : '' }}>
                        <div class="flex items-center gap-2 border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-600 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700 transition hover:border-gray-300">
                            <span>📝</span> Chèque
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition shadow-sm shadow-green-200">
                    <i class="fas fa-save"></i> Enregistrer le paiement
                </button>
                <button type="button" onclick="annulerSelection()"
                        class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <a href="{{ route('paiements.index') }}"
                   class="flex items-center gap-2 text-gray-400 hover:text-gray-600 px-4 py-2.5 rounded-xl text-sm transition ml-auto">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ===== ALERT MODAL ===== --}}
<div id="alert_modal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="fermerAlert()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 max-w-md w-full mx-4 animate-bounce-in">
        <div class="flex items-start gap-4 mb-4">
            <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center shrink-0">
                <i class="fas fa-clock text-orange-500 text-lg"></i>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 mb-1">Paiement en attente</h4>
                <p id="alert_modal_text" class="text-sm text-gray-500 leading-relaxed"></p>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="confirmerSelection()"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-sm font-medium transition">
                <i class="fas fa-check mr-1"></i> Procéder au paiement
            </button>
            <button onclick="fermerAlert()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 py-2.5 rounded-xl text-sm font-medium transition">
                Annuler
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let appartementSelectionne = null;

// === VILLE → IMMEUBLES ===
document.getElementById('filtre_ville').addEventListener('change', function () {
    const ville = this.value;
    const selImm = document.getElementById('filtre_immeuble');
    const selApp = document.getElementById('filtre_appartement');

    selImm.innerHTML = '<option value="">— Sélectionner —</option>';
    selApp.innerHTML = '<option value="">— Sélectionner —</option>';
    selImm.disabled = true;
    selApp.disabled = true;
    cacherTableau();

    if (!ville) return;

    fetch(`{{ route('paiements.getImmeubles') }}?ville=${encodeURIComponent(ville)}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(imm => {
                selImm.innerHTML += `<option value="${imm.id}">${imm.nom}</option>`;
            });
            selImm.disabled = false;
        });
});

// === IMMEUBLE → APPARTEMENTS ===
document.getElementById('filtre_immeuble').addEventListener('change', function () {
    const immId = this.value;
    const selApp = document.getElementById('filtre_appartement');
    const immNom = this.options[this.selectedIndex]?.text ?? '';

    selApp.innerHTML = '<option value="">— Sélectionner —</option>';
    selApp.disabled = true;
    cacherTableau();

    if (!immId) return;

    chargerAppartements(immId, immNom);
});

// === APPARTEMENT SELECT ===
document.getElementById('filtre_appartement').addEventListener('change', function () {
    const appId = parseInt(this.value);
    if (!appId) return;

    const immId = document.getElementById('filtre_immeuble').value;
    fetch(`{{ route('paiements.getAppartements') }}?immeuble_id=${immId}`)
        .then(r => r.json())
        .then(data => {
            const app = data.find(a => a.id === appId);
            if (app) clicAppartement(app);
        });
});

function chargerAppartements(immId, immNom) {
    fetch(`{{ route('paiements.getAppartements') }}?immeuble_id=${immId}`)
        .then(r => r.json())
        .then(data => {
            const selApp = document.getElementById('filtre_appartement');
            data.forEach(app => {
                const icon = app.statut === 'payé' ? '🟢' : '🔴';
                selApp.innerHTML += `<option value="${app.id}">${icon} Appart. ${app.numero} — ${app.occupant}</option>`;
            });
            selApp.disabled = false;
            afficherTableau(data, immNom);
        });
}

// === TABLEAU ===
function afficherTableau(appartements, immNom) {
    document.getElementById('tableau_titre').textContent = immNom;
    document.getElementById('tableau_count').textContent = `${appartements.length} appartement(s)`;

    const body = document.getElementById('tableau_body');
    body.innerHTML = '';

    appartements.forEach(app => {
        const isPaye   = app.statut === 'payé';
        const montant  = app.montant ?? 0;
        const resteDu  = app.reste_du ?? 0;

        let statutBadge, actionBtns;

        if (isPaye) {
            statutBadge = `<span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-medium px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Payé</span>`;
            actionBtns = `<span class="text-gray-300 text-xs italic">—</span>`;
        } else if (resteDu > 0) {
            statutBadge = `<span class="inline-flex items-center gap-1.5 bg-orange-100 text-orange-700 text-xs font-medium px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>En attente</span>`;
            actionBtns = `
                <button onclick='clicAppartement(${JSON.stringify(app).replace(/'/g, "&#39;")})'
                        class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition mr-2">
                    <i class="fas fa-money-bill-wave"></i> Payer
                </button>
                <a href="{{ route('paiements.index') }}"
                   class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-edit"></i> Modifier
                </a>`;
        } else {
            statutBadge = `<span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 text-xs font-medium px-3 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Non payé</span>`;
            actionBtns = `
                <a href="{{ route('paiements.index') }}"
                   class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-edit"></i> Modifier
                </a>`;
        }

        body.innerHTML += `
            <tr class="hover:bg-gray-50/70 transition">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-xs font-bold text-blue-600">
                            ${app.numero}
                        </div>
                        <span class="text-sm font-medium text-gray-700">Appart. ${app.numero}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">${app.occupant}</td>
                <td class="px-6 py-4">
                    <span class="text-sm font-semibold ${isPaye ? 'text-gray-400' : 'text-red-600'}">
                        ${isPaye ? '—' : resteDu.toLocaleString('fr-MA') + ' MAD'}
                    </span>
                </td>
                <td class="px-6 py-4">${statutBadge}</td>
                <td class="px-6 py-4">${actionBtns}</td>
            </tr>`;
    });

    document.getElementById('tableau_section').classList.remove('hidden');
}

function cacherTableau() {
    document.getElementById('tableau_section').classList.add('hidden');
    document.getElementById('form_section').classList.add('hidden');
    appartementSelectionne = null;
}

// === CLIC PAYER ===
function clicAppartement(app) {
    appartementSelectionne = app;
    document.getElementById('alert_modal_text').innerHTML =
        `Appartement <strong class="text-gray-800">N° ${app.numero}</strong> — ${app.occupant}<br>
         Reste dû : <strong class="text-red-600">${app.reste_du.toLocaleString('fr-MA')} MAD</strong><br>
         <span class="text-xs text-gray-400 mt-1 block">Voulez-vous procéder au paiement ?</span>`;
    document.getElementById('alert_modal').classList.remove('hidden');
}

function fermerAlert() {
    document.getElementById('alert_modal').classList.add('hidden');
    appartementSelectionne = null;
}

function confirmerSelection() {
    document.getElementById('alert_modal').classList.add('hidden');
    if (appartementSelectionne) remplirFormulaire(appartementSelectionne);
}

// === REMPLIR FORMULAIRE ===
function remplirFormulaire(app) {
    document.getElementById('f_charge_id').value   = app.charge_id ?? '';
    document.getElementById('f_occupant_id').value = app.occupant_id ?? '';
    document.getElementById('f_montant').value     = app.reste_du ?? '';
    document.getElementById('form_appart_label').textContent =
        `Appartement ${app.numero} — ${app.occupant} — Reste dû : ${app.reste_du.toLocaleString('fr-MA')} MAD`;
    document.getElementById('info_charge_text').textContent =
        `Charge associée à l'appartement ${app.numero}. Reste à payer : ${app.reste_du.toLocaleString('fr-MA')} MAD`;
    document.getElementById('info_charge').classList.remove('hidden');
    document.getElementById('form_section').classList.remove('hidden');
    document.getElementById('form_section').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function annulerSelection() {
    document.getElementById('form_section').classList.add('hidden');
    document.getElementById('info_charge').classList.add('hidden');
    document.getElementById('f_charge_id').value   = '';
    document.getElementById('f_occupant_id').value = '';
    document.getElementById('f_montant').value     = '';
    appartementSelectionne = null;
}
</script>
@endpush