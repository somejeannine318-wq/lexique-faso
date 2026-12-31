<?php
namespace App\Http\Controllers;

use App\Models\{Categorie, Langue, Mot};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotController extends Controller
{
    public function index(Request $request) // liste, filtres, recherche
    {
        $mots = Mot::with(['langue', 'categorie'])
            ->when($request->langue_id, fn ($q, $v) => $q->where('langue_id', $v))
            ->when($request->categorie_id, fn ($q, $v) => $q->where('categorie_id', $v))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($s) => $s
                ->where('mot_francais', 'like', "%$v%")
                ->orWhere('traduction', 'like', "%$v%")))
            ->orderBy('mot_francais')
            ->paginate(15)  // 15 mots par page
            ->withQueryString(); // garde les filtres en changeant de page
        return view('mots.index', ['mots' => $mots] + $this->listes());
    }
    public function create() { return view('mots.create', $this->listes()); }
    public function store(Request $request) // enregistre un nouveau mot
    {
        Mot::create($this->valider($request));
        return redirect()->route('mots.index')->with('ok', 'Mot ajouté.');
    }
    public function show(Mot $mot) { return view('mots.show', ['mot' => $mot]); }
    public function edit(Mot $mot)
    {
        return view('mots.edit', ['mot' => $mot] + $this->listes());
    }

    public function update(Request $request, Mot $mot)
    {
        $mot->update($this->valider($request, $mot));
        return redirect()->route('mots.show', $mot)->with('ok', 'Mot modifié.');
    }
    
    public function destroy(Mot $mot)
    {
        $mot->delete();
        return redirect()->route('mots.index')->with('ok', 'Mot supprimé.');
    }

    public function duJour() // un mot au hasard
    {
        return redirect()->route('mots.show', Mot::inRandomOrder()->firstOrFail());
    }

    private function listes(): array // pour les menus déroulants
    {
        return ['langues' => Langue::all(), 'categories' => Categorie::all()];
    }

    private function valider(Request $request, ?Mot $mot = null): array
    {
        return $request->validate([
            'langue_id' => 'required|exists:langues,id',
            'categorie_id' => 'required|exists:categories,id',
            'mot_francais' => ['required', 'string', 'max:255',
               // interdit le doublon dans la même langue
                Rule::unique('mots')->where('langue_id', $request->langue_id)
                        ->ignore($mot?->id)],
                'traduction' => 'required|string|max:255',

                'prononciation' => 'nullable|string|max:255',
                'exemple_phrase' => 'nullable|string',
        ]);
    }
}


