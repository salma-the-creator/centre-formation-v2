<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalleController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche'));
        $type = $request->query('type');
        $statut = $request->query('statut');

        $salles = Salle::query()
            ->withCount('seances')
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where('nom', 'like', "%{$recherche}%");
            })
            ->when($type, fn($query) => $query->where('type', $type))
            ->when($statut, fn($query) => $query->where('statut', $statut))
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        return view('admin.salles.index', [
            'salles' => $salles,
            'recherche' => $recherche,
            'type' => $type,
            'statut' => $statut,
            'types' => [
                'informatique' => 'Informatique',
                'cours' => 'Salle de cours',
                'conference' => 'Conférence',
            ],
            'statuts' => [
                'en_service' => 'En service',
                'hors_service' => 'Hors service',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.salles.create', [
            'salle' => new Salle([
                'capacite' => 20,
                'type' => 'cours',
                'statut' => 'en_service',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation());

        $data['equipements'] = filled($data['equipements'] ?? null)
            ? array_values(array_filter(array_map('trim', explode(',', $data['equipements']))))
            : null;

        $salle = Salle::create($data);

        return redirect()
            ->route('admin.salles.show', $salle)
            ->with('success', 'La salle a été créée.');
    }

    public function show(Salle $salle): View
    {
        $salle->loadCount('seances');

        return view('admin.salles.show', compact('salle'));
    }

    public function edit(Salle $salle): View
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle): RedirectResponse
    {
        $data = $request->validate($this->reglesValidation($salle));

        $data['equipements'] = filled($data['equipements'] ?? null)
            ? array_values(array_filter(array_map('trim', explode(',', $data['equipements']))))
            : null;

        $salle->update($data);

        return redirect()
            ->route('admin.salles.show', $salle)
            ->with('success', 'La salle a été modifiée.');
    }

    public function destroy(Salle $salle): RedirectResponse
    {
        if ($salle->seances()->exists()) {
            return redirect()
                ->route('admin.salles.index')
                ->with('error', 'Impossible de supprimer cette salle : elle possède déjà des séances.');
        }

        $salle->delete();

        return redirect()
            ->route('admin.salles.index')
            ->with('success', 'La salle a été supprimée.');
    }

    private function reglesValidation(?Salle $salle = null): array
    {
        return [
            'nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('salles', 'nom')->ignore($salle?->id),
            ],
            'capacite' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
            'type' => [
                'required',
                Rule::in(Salle::TYPES),
            ],
            'equipements' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'statut' => [
                'required',
                Rule::in(Salle::STATUTS),
            ],
        ];
    }
}
