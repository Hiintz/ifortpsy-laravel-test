<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Inscriptions - Psycho Praticien</title>
    @vite(['resources/css/style.css'])
</head>
<body>
    <div class="container">
        <header>
            <h1>Gestion des Inscriptions</h1>
            <p>Formation "Psycho Praticien"</p>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="toolbar">
            <div class="search-bar">
                <input type="text" placeholder="Rechercher par nom ou e-mail..." name="search" value="{{ request('search') }}">
            </div>
            <div class="filters">
                <select name="statut_filtre" onchange="filterByStatus()">
                    <option value="">Tous les statuts</option>
                    <option value="validee" {{ request('statut') == 'validee' ? 'selected' : '' }}>Validée</option>
                    <option value="en-attente" {{ request('statut') == 'en-attente' ? 'selected' : '' }}>En attente</option>
                    <option value="dossier-incomplet" {{ request('statut') == 'dossier-incomplet' ? 'selected' : '' }}>Dossier incomplet</option>
                </select>
                @if(request('search') || request('statut'))
                    <button type="button" class="btn-reset" onclick="resetFilters()" title="Réinitialiser les filtres">
                        🔄
                    </button>
                @endif
            </div>
            <a href="{{ route('inscriptions.create') }}" class="btn btn-primary">Ajouter une inscription</a>
        </div>

        <div class="listing-container">
            <table>
                <thead>
                    <tr>
                        <th>Priorité</th>
                        <th>Nom du participant</th>
                        <th>Contact</th>
                        <th>Date d'inscription</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inscriptions as $inscription)
                        <tr class="statut-{{ $inscription->statut }} {{ $inscription->est_prioritaire ? 'prioritaire' : '' }}">
                            <td class="priorite">
                                <form action="{{ route('inscriptions.togglePriority', $inscription) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ $inscription->est_prioritaire ? 'Retirer la priorité' : 'Mettre en avant' }}" 
                                            class="{{ $inscription->est_prioritaire ? 'active' : '' }}">
                                        {{ $inscription->est_prioritaire ? '★' : '☆' }}
                                    </button>
                                </form>
                            </td>
                            <td>{{ $inscription->nom }}</td>
                            <td>{{ $inscription->email }}</td>
                            <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge">
                                    @switch($inscription->statut)
                                        @case('validee')
                                            Validée
                                            @break
                                        @case('en-attente')
                                            En attente
                                            @break
                                        @case('dossier-incomplet')
                                            Dossier incomplet
                                            @break
                                        @case('annulee')
                                            Annulée
                                            @break
                                    @endswitch
                                </span>
                            </td>
                            <td class="actions">
                                <a href="{{ route('inscriptions.edit', $inscription) }}">Modifier</a>
                                <form id="delete-form-{{ $inscription->id }}" action="{{ route('inscriptions.destroy', $inscription) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <a href="#" onclick="showDeleteModal('{{ $inscription->nom }}', {{ $inscription->id }})" class="delete-link">Supprimer</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">
                                Aucune inscription trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inscriptions instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="pagination-container">
                {{ $inscriptions->links('custom-pagination') }}
            </div>
        @endif
    </div>

    <!-- Modal de confirmation de suppression -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirmer la suppression</h3>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer l'inscription de <strong id="personName"></strong> ?</p>
                <p class="warning">Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Supprimer</button>
            </div>
        </div>
    </div>

    <script>
        function filterByStatus() {
            const select = document.querySelector('select[name="statut_filtre"]');
            const search = document.querySelector('input[name="search"]').value;
            
            let url = new URL(window.location.href);
            if (select.value) {
                url.searchParams.set('statut', select.value);
            } else {
                url.searchParams.delete('statut');
            }
            
            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }
            
            window.location.href = url.toString();
        }

        // Fonction pour réinitialiser tous les filtres
        function resetFilters() {
            // Réinitialiser les champs
            document.querySelector('input[name="search"]').value = '';
            document.querySelector('select[name="statut_filtre"]').value = '';
            
            // Rediriger vers la page sans paramètres
            window.location.href = '{{ route("inscriptions.index") }}';
        }

        // Gestion de la recherche en temps réel
        document.querySelector('input[name="search"]').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                filterByStatus();
            }
        });

        // Variables pour la modal de suppression
        let currentDeleteId = null;

        // Fonction pour afficher la modal de suppression
        function showDeleteModal(nom, id) {
            currentDeleteId = id;
            document.getElementById('personName').textContent = nom;
            document.getElementById('deleteModal').style.display = 'block';
            // Empêcher le scroll de la page
            document.body.style.overflow = 'hidden';
        }

        // Fonction pour fermer la modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            currentDeleteId = null;
        }

        // Fonction pour confirmer la suppression
        function confirmDelete() {
            if (currentDeleteId) {
                document.getElementById('delete-form-' + currentDeleteId).submit();
            }
        }

        // Fermer la modal en cliquant en dehors
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }

        // Fermer la modal avec la touche Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
