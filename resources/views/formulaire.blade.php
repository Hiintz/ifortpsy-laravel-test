<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Inscription - Psycho Praticien</title>
    @vite(['resources/css/style.css'])
</head>
<body>
    <div class="container">
        <header>
            <h1>Nouvelle Inscription</h1>
            <p>Ajouter un nouveau participant à la formation "Psycho Praticien".</p>
        </header>

        <form action="{{ route('inscriptions.store') }}" method="POST" class="inscription-form">
            @csrf
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Jean Dupont" required value="{{ old('nom') }}">
                @error('nom')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="Ex: jean.dupont@email.com" required value="{{ old('email') }}">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" placeholder="Ex: 06 12 34 56 78" value="{{ old('telephone') }}">
                @error('telephone')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="date_inscription">Date d'inscription</label>
                <input type="date" id="date_inscription" name="date_inscription" required value="{{ old('date_inscription', date('Y-m-d')) }}">
                @error('date_inscription')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="statut">Statut de l'inscription</label>
                <select id="statut" name="statut">
                    <option value="en-attente" {{ old('statut', 'en-attente') == 'en-attente' ? 'selected' : '' }}>En attente de paiement</option>
                    <option value="validee" {{ old('statut') == 'validee' ? 'selected' : '' }}>Validée</option>
                    <option value="dossier-incomplet" {{ old('statut') == 'dossier-incomplet' ? 'selected' : '' }}>Dossier incomplet</option>
                    <option value="annulee" {{ old('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer l'inscription</button>
                <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
