<?php
// database/seeders/OrganisationSeeder.php

namespace Database\Seeders;

use App\Models\Organisation;
use Illuminate\Database\Seeder;

class OrganisationSeeder extends Seeder
{
    public function run(): void
    {
        $organisations = [
            [
                'code' => 'MPLAN',
                'nom' => 'MPLAN',
                'nom_complet' => 'MINISTERE DU PLAN ET DU DEVELOPPEMENT',
                'description' => 'Ministère coordinateur du système PTA - Responsable de la planification et du développement national',
                'adresse' => 'Abidjan, Plateau, Côte d\'Ivoire',
                'telephone' => '+225 27 20 21 22 23',
                'email' => 'contact@plan.gouv.ci',
                'statut' => 'actif'
            ],
            [
                'code' => 'MFFE',
                'nom' => 'MFFE',
                'nom_complet' => 'MINISTERE DE LA FEMME, DE LA FAMILLE ET DE L\'ENFANT',
                'description' => 'Ministère en charge de la promotion de la femme, de la famille et de l\'enfant',
                'adresse' => 'Abidjan, Côte d\'Ivoire',
                'telephone' => '+225 27 21 32 43 54',
                'email' => 'contact@mffe.gouv.ci',
                'statut' => 'actif'
            ],
            [
                'code' => 'MEN',
                'nom' => 'MEN',
                'nom_complet' => 'MINISTERE DE L\'EDUCATION NATIONALE',
                'description' => 'Ministère de l\'Education Nationale et de l\'Enseignement Technique',
                'adresse' => 'Abidjan, Côte d\'Ivoire',
                'telephone' => '+225 27 22 33 44 55',
                'email' => 'contact@men.gouv.ci',
                'statut' => 'actif'
            ],
            [
                'code' => 'MS',
                'nom' => 'MS',
                'nom_complet' => 'MINISTERE DE LA SANTE',
                'description' => 'Ministère de la Santé, de l\'Hygiène Publique et de la Couverture Maladie Universelle',
                'adresse' => 'Abidjan, Côte d\'Ivoire',
                'telephone' => '+225 27 23 34 45 56',
                'email' => 'contact@sante.gouv.ci',
                'statut' => 'actif'
            ],
            [
                'code' => 'MEFP',
                'nom' => 'MEFP',
                'nom_complet' => 'MINISTERE DE L\'ECONOMIE, DES FINANCES ET DU PLAN',
                'description' => 'Ministère de l\'Economie, des Finances et du Plan',
                'adresse' => 'Abidjan, Plateau, Côte d\'Ivoire',
                'telephone' => '+225 27 24 35 46 57',
                'email' => 'contact@finances.gouv.ci',
                'statut' => 'actif'
            ]
        ];

        foreach ($organisations as $org) {
            Organisation::create($org);
        }

        $this->command->info('✅ 5 organisations créées avec succès');
    }
}