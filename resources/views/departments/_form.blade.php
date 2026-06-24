<div class="form-group">
    <label for="nom">Nom du département *</label>
    <input id="nom" type="text" name="nom" value="{{ old('nom', $department->nom ?? '') }}">
    @error('nom')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="localisation">Localisation *</label>
    <input id="localisation" type="text" name="localisation" value="{{ old('localisation', $department->localisation ?? '') }}">
    @error('localisation')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5">{{ old('description', $department->description ?? '') }}</textarea>
    @error('description')
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>

<div class="form-buttons">
    <button class="btn" type="submit">{{ $buttonText }}</button>
    <a class="btn secondary" href="{{ route('departments.index') }}">Annuler</a>
</div>
