<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inscription;
use Carbon\Carbon;

class InscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inscriptions = [
            [
                'nom' => 'Alain Terrieur',
                'email' => 'alain.terrieur@maison.fr',
                'telephone' => '01 23 45 67 89',
                'statut' => 'validee',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Jean Bombeur',
                'email' => 'jean.bombeur@explosion.fr',
                'telephone' => '02 34 56 78 90',
                'statut' => 'en-attente',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Ella Vator',
                'email' => 'ella.vator@hauteur.fr',
                'telephone' => '03 45 67 89 01',
                'statut' => 'validee',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Harry Cover',
                'email' => 'harry.cover@livre.fr',
                'telephone' => '04 56 78 90 12',
                'statut' => 'dossier-incomplet',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Anita Bath',
                'email' => 'anita.bath@proprete.fr',
                'telephone' => '05 67 89 01 23',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Justin Case',
                'email' => 'justin.case@secours.fr',
                'telephone' => '06 78 90 12 34',
                'statut' => 'en-attente',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Anna Gram',
                'email' => 'anna.gram@lettres.fr',
                'telephone' => '07 89 01 23 45',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Paul Bearer',
                'email' => 'paul.bearer@cimetiere.fr',
                'telephone' => '08 90 12 34 56',
                'statut' => 'annulee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Paige Turner',
                'email' => 'paige.turner@bibliothèque.fr',
                'telephone' => '09 01 23 45 67',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Ray Zinn',
                'email' => 'ray.zinn@fruits.fr',
                'telephone' => '01 12 34 56 78',
                'statut' => 'en-attente',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Sue Flay',
                'email' => 'sue.flay@cuisine.fr',
                'telephone' => '02 23 45 67 89',
                'statut' => 'dossier-incomplet',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Terry Bull',
                'email' => 'terry.bull@peur.fr',
                'telephone' => '03 34 56 78 90',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Will Power',
                'email' => 'will.power@energie.fr',
                'telephone' => '04 45 67 89 01',
                'statut' => 'validee',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Al Dente',
                'email' => 'al.dente@pates.fr',
                'telephone' => '05 56 78 90 12',
                'statut' => 'en-attente',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Art Vandelay',
                'email' => 'art.vandelay@architecte.fr',
                'telephone' => '06 67 89 01 23',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Barb Dwyer',
                'email' => 'barb.dwyer@cloture.fr',
                'telephone' => '07 78 90 12 34',
                'statut' => 'dossier-incomplet',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Bea Minor',
                'email' => 'bea.minor@musique.fr',
                'telephone' => '08 89 01 23 45',
                'statut' => 'validee',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Crystal Clear',
                'email' => 'crystal.clear@transparent.fr',
                'telephone' => '09 90 12 34 56',
                'statut' => 'en-attente',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Doug Hole',
                'email' => 'doug.hole@jardin.fr',
                'telephone' => '01 01 23 45 67',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Earl Lee Riser',
                'email' => 'earl.lee.riser@reveil.fr',
                'telephone' => '02 12 34 56 78',
                'statut' => 'annulee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Forrest Green',
                'email' => 'forrest.green@nature.fr',
                'telephone' => '03 23 45 67 89',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Gail Force',
                'email' => 'gail.force@tempete.fr',
                'telephone' => '04 34 56 78 90',
                'statut' => 'en-attente',
                'est_prioritaire' => true,
            ],
            [
                'nom' => 'Helen Back',
                'email' => 'helen.back@retour.fr',
                'telephone' => '05 45 67 89 01',
                'statut' => 'dossier-incomplet',
                'est_prioritaire' => false,
            ],
            [
                'nom' => 'Ima Hogg',
                'email' => 'ima.hogg@ferme.fr',
                'telephone' => '06 56 78 90 12',
                'statut' => 'validee',
                'est_prioritaire' => false,
            ],
        ];

        foreach ($inscriptions as $index => $inscription) {
            // Générer des dates d'inscription variées sur les 30 derniers jours
            $dateInscription = Carbon::now()->subDays(rand(1, 30));

            Inscription::create([
                'nom' => $inscription['nom'],
                'email' => $inscription['email'],
                'telephone' => $inscription['telephone'],
                'date_inscription' => $dateInscription,
                'statut' => $inscription['statut'],
                'est_prioritaire' => $inscription['est_prioritaire'],
            ]);
        }

        $this->command->info(count($inscriptions) . ' inscriptions créées avec succès !');
    }
}
