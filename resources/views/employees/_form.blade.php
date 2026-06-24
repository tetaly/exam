<div class="form-row">
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input id="nom" type="text" name="nom" value="{{ old('nom', $employee->nom ?? '') }}">
        @error('nom')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="prenom">Prénom *</label>
        <input id="prenom" type="text" name="prenom" value="{{ old('prenom', $employee->prenom ?? '') }}">
        @error('prenom')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="email">Adresse e-mail *</label>
        <input id="email" type="email" name="email" value="{{ old('email', $employee->email ?? '') }}">
        @error('email')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="fonction">Fonction *</label>
        <input id="fonction" type="text" name="fonction" value="{{ old('fonction', $employee->fonction ?? '') }}">
        @error('fonction')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="department_id">Département *</label>
        <select id="department_id" name="department_id">
            <option value="">-- Choisir --</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected(old('department_id', $employee->department_id ?? '') == $department->id)>
                    {{ $department->nom }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="date_embauche">Date d’embauche *</label>
        <input id="date_embauche" type="date" name="date_embauche"
               value="{{ old('date_embauche', isset($employee) ? $employee->date_embauche->format('Y-m-d') : '') }}">
        @error('date_embauche')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="salaire">Salaire en DH *</label>
        <input id="salaire" type="number" step="0.01" min="0" name="salaire"
               value="{{ old('salaire', $employee->salaire ?? '') }}">
        @error('salaire')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="photo">Photo (JPG, PNG ou WEBP - 2 Mo maximum)</label>
        <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
        @error('photo')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-buttons">
    <button class="btn" type="submit">{{ $buttonText }}</button>
    <a class="btn secondary" href="{{ route('employees.index') }}">Annuler</a>
</div>
