<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Inscription - Psycho Praticien</title>
    @vite(['resources/css/style.css'])
</head>
<body>
    <div class="container">
        <header>
            <h1>Modifier l'Inscription</h1>
            <p>Modifier les informations de {{ $inscription->nom }}.</p>
        </header>

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('inscriptions.update', $inscription) }}" method="POST" class="inscription-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Jean Dupont" required value="{{ old('nom', $inscription->nom) }}">
                @error('nom')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="Ex: jean.dupont@email.com" required value="{{ old('email', $inscription->email) }}">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" placeholder="Ex: 06 12 34 56 78" value="{{ old('telephone', $inscription->telephone) }}">
                @error('telephone')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="date_inscription">Date d'inscription</label>
                <input type="date" id="date_inscription" name="date_inscription" required value="{{ old('date_inscription', $inscription->date_inscription->format('Y-m-d')) }}">
                @error('date_inscription')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="statut">Statut de l'inscription</label>
                <select id="statut" name="statut">
                    <option value="en-attente" {{ old('statut', $inscription->statut) == 'en-attente' ? 'selected' : '' }}>En attente de paiement</option>
                    <option value="validee" {{ old('statut', $inscription->statut) == 'validee' ? 'selected' : '' }}>Validée</option>
                    <option value="dossier-incomplet" {{ old('statut', $inscription->statut) == 'dossier-incomplet' ? 'selected' : '' }}>Dossier incomplet</option>
                    <option value="annulee" {{ old('statut', $inscription->statut) == 'annulee' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="est_prioritaire" value="1" {{ old('est_prioritaire', $inscription->est_prioritaire) ? 'checked' : '' }}>
                    Marquer comme prioritaire
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre à jour l'inscription</button>
                <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
