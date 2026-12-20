@extends('layouts.espace')

@section('title', 'Tableau de bord')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    @section('heading', 'Tableau de bord')

    @section('description')
    <p class="mt-1 text-sm text-gray-500">
        Bienvenue {{ auth()->user()->name }}. Voici le résumé de votre centre.
    </p>
    @endsection

    {{-- Statistiques générales --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold text-gray-800">
            Vue générale
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Étudiants actifs</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $stats['etudiants'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Formateurs actifs</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $stats['formateurs'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Formations disponibles</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $stats['formations'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Groupes actifs ou planifiés</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $stats['groupes'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total des séances</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $stats['seances'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Séances à venir</p>
                <p class="mt-2 text-3xl font-bold text-blue-600">
                    {{ $stats['seances_a_venir'] }}
                </p>
            </div>

        </div>
    </section>

    {{-- Inscriptions --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold text-gray-800">
            Suivi des inscriptions
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-green-200 bg-green-50 p-5">
                <p class="text-sm text-green-700">Confirmées</p>
                <p class="mt-2 text-3xl font-bold text-green-800">
                    {{ $inscriptions['confirmees'] }}
                </p>
            </div>

            <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-5">
                <p class="text-sm text-yellow-700">En attente</p>
                <p class="mt-2 text-3xl font-bold text-yellow-800">
                    {{ $inscriptions['en_attente'] }}
                </p>
            </div>

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <p class="text-sm text-red-700">Annulées</p>
                <p class="mt-2 text-3xl font-bold text-red-800">
                    {{ $inscriptions['annulees'] }}
                </p>
            </div>

        </div>
    </section>

    {{-- Finances --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold text-gray-800">
            Situation financière
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total encaissé</p>
                <p class="mt-2 text-2xl font-bold text-green-700">
                    {{ number_format($finances['encaisse'], 2, ',', ' ') }} DH
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Solde restant à payer</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">
                    {{ number_format($finances['solde_restant'], 2, ',', ' ') }} DH
                </p>
            </div>

        </div>
    </section>

    {{-- Présences --}}
    <section>
        <h2 class="mb-3 text-lg font-semibold text-gray-800">
            Suivi des présences
        </h2>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Présents</p>
                <p class="mt-2 text-2xl font-bold text-green-600">
                    {{ $presences['present'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Absents</p>
                <p class="mt-2 text-2xl font-bold text-red-600">
                    {{ $presences['absent'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">En retard</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">
                    {{ $presences['retard'] }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Absences justifiées</p>
                <p class="mt-2 text-2xl font-bold text-blue-600">
                    {{ $presences['absence_justifiee'] }}
                </p>
            </div>

        </div>
    </section>

    {{-- Activité récente --}}
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Derniers paiements --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold text-gray-800">
                    Derniers paiements
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Étudiant</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Montant</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($derniersPaiements as $paiement)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $paiement->inscription?->etudiant?->nom_complet ?? 'Étudiant inconnu' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $paiement->date_paiement?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-green-700">
                                {{ number_format((float) $paiement->montant, 2, ',', ' ') }} DH
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                Aucun paiement enregistré.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Dernières inscriptions --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold text-gray-800">
                    Dernières inscriptions
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Étudiant</th>
                            <th class="px-4 py-3">Groupe</th>
                            <th class="px-4 py-3">Statut</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($dernieresInscriptions as $inscription)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $inscription->etudiant?->nom_complet ?? 'Étudiant inconnu' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $inscription->groupe?->nom ?? '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @if ($inscription->statut === \App\Models\Inscription::STATUT_CONFIRMEE)
                                <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">
                                    Confirmée
                                </span>
                                @elseif ($inscription->statut === \App\Models\Inscription::STATUT_EN_ATTENTE)
                                <span class="rounded-full bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-700">
                                    En attente
                                </span>
                                @else
                                <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                    Annulée
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                Aucune inscription enregistrée.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>

</div>
@endsection