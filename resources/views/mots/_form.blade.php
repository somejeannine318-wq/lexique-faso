@csrf {{-- protection obligatoire des formulaires --}}

@foreach ($errors->all() as $erreur)
    <div class="alert alert-danger">{{ $erreur }}</div>
@endforeach

<select name="langue_id" class="form-select mb-2" required>
    @foreach ($langues as $l)
        <option value="{{ $l->id }}" @selected(old('langue_id', $mot->langue_id ?? '') == $l->id)>
            {{ $l->nom }}</option>
    @endforeach
</select>
<select name="categorie_id" class="form-select mb-2" required>
    @foreach ($categories as $c)
        <option value="{{ $c->id }}"
            @selected(old('categorie_id', $mot->categorie_id ?? '') == $c->id)>{{ $c->nom }}</option>
    @endforeach
</select>
<input name="mot_francais" class="form-control mb-2" placeholder="Mot français" required
        value="{{ old('mot_francais', $mot->mot_francais ?? '') }}">
<input name="traduction" class="form-control mb-2" placeholder="Traduction" required
        value="{{ old('traduction', $mot->traduction ?? '') }}">
<input name="prononciation" class="form-control mb-2" placeholder="Prononciation"
        value="{{ old('prononciation', $mot->prononciation ?? '') }}">
<textarea name="exemple_phrase" class="form-control mb-2"
    placeholder="Phrase d'exemple">{{ old('exemple_phrase', $mot->exemple_phrase ?? '') }}</textarea>
<button class="btn btn-success">Enregistrer</button>