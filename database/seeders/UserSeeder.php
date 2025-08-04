<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\{User, Organisation};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $mplan = Organisation::where('code', 'MPLAN')->first();
        $mffe = Organisation::where('code', 'MFFE')->first();
        $men = Organisation::where('code', 'MEN')->first();
        $ms = Organisation::where('code', 'MS')->first();
        $mefp = Organisation::where('code', 'MEFP')->first();

        $users = [
            // ===============================
            // MINISTERE DU PLAN - COORDINATEUR
            // ===============================
            
            // Super Admin
            [
                'organisation_id' => $mplan->id,
                'nom' => 'KONE',
                'prenoms' => 'Abdoulaye',
                'email' => 'superadmin@plan.gouv.ci',
                'password' => Hash::make('SuperAdmin@2024'),
                'role' => 'super_admin',
                'structure_service' => 'Direction Générale de la Planification',
                'poste' => 'Directeur Général - Coordinateur Système PTA',
                'telephone' => '+225 27 20 21 22 23',
                'statut' => 'actif'
            ],
            
            // Admin Ministère du Plan
            [
                'organisation_id' => $mplan->id,
                'nom' => 'DIABATE',
                'prenoms' => 'Fatoumata',
                'email' => 'admin@plan.gouv.ci',
                'password' => Hash::make('AdminPlan@2024'),
                'role' => 'admin_organisation',
                'structure_service' => 'Direction de la Coordination des PTA',
                'poste' => 'Directrice - Administratrice Ministère du Plan',
                'telephone' => '+225 27 20 25 26 27',
                'statut' => 'actif'
            ],
            
            // Utilisateur saisie Plan
            [
                'organisation_id' => $mplan->id,
                'nom' => 'OUATTARA',
                'prenoms' => 'Sekou',
                'email' => 'saisie@plan.gouv.ci',
                'password' => Hash::make('SaisiePlan@2024'),
                'role' => 'saisie',
                'structure_service' => 'Direction de la Planification Stratégique',
                'poste' => 'Chargé de Planification',
                'telephone' => '+225 07 08 09 10 11',
                'statut' => 'actif'
            ],

            // ===============================
            // MINISTERE DE LA FEMME, FAMILLE ET ENFANT
            // ===============================
            
            // Admin MFFE
            [
                'organisation_id' => $mffe->id,
                'nom' => 'KOUAME',
                'prenoms' => 'Marie-Claire',
                'email' => 'admin@mffe.gouv.ci',
                'password' => Hash::make('AdminMffe@2024'),
                'role' => 'admin_organisation',
                'structure_service' => 'Cabinet du Ministre',
                'poste' => 'Directrice de Cabinet - Administratrice MFFE',
                'telephone' => '+225 27 21 32 43 54',
                'statut' => 'actif'
            ],
            
            // Utilisateur saisie MFFE
            [
                'organisation_id' => $mffe->id,
                'nom' => 'TRAORE',
                'prenoms' => 'Aminata',
                'email' => 'saisie@mffe.gouv.ci',
                'password' => Hash::make('SaisieMffe@2024'),
                'role' => 'saisie',
                'structure_service' => 'Direction des Programmes Femme',
                'poste' => 'Chargée de Programmes',
                'telephone' => '+225 01 02 03 04 05',
                'statut' => 'actif'
            ],

            // ===============================
            // MINISTERE DE L'EDUCATION NATIONALE
            // ===============================
            
            // Admin MEN
            [
                'organisation_id' => $men->id,
                'nom' => 'BAMBA',
                'prenoms' => 'Seydou',
                'email' => 'admin@men.gouv.ci',
                'password' => Hash::make('AdminMen@2024'),
                'role' => 'admin_organisation',
                'structure_service' => 'Secrétariat Général',
                'poste' => 'Secrétaire Général - Administrateur MEN',
                'telephone' => '+225 27 22 33 44 55',
                'statut' => 'actif'
            ],

            // ===============================
            // MINISTERE DE LA SANTE
            // ===============================
            
            // Admin MS
            [
                'organisation_id' => $ms->id,
                'nom' => 'GNAGNE',
                'prenoms' => 'Adjoua',
                'email' => 'admin@sante.gouv.ci',
                'password' => Hash::make('AdminSante@2024'),
                'role' => 'admin_organisation',
                'structure_service' => 'Direction Générale de la Santé',
                'poste' => 'Directrice Générale - Administratrice MS',
                'telephone' => '+225 27 23 34 45 56',
                'statut' => 'actif'
            ],

            // ===============================
            // MINISTERE DE L'ECONOMIE ET FINANCES
            // ===============================
            
            // Admin MEFP
            [
                'organisation_id' => $mefp->id,
                'nom' => 'COULIBALY',
                'prenoms' => 'Ibrahim',
                'email' => 'admin@finances.gouv.ci',
                'password' => Hash::make('AdminFinances@2024'),
                'role' => 'admin_organisation',
                'structure_service' => 'Direction Générale du Budget',
                'poste' => 'Directeur Général - Administrateur MEFP',
                'telephone' => '+225 27 24 35 46 57',
                'statut' => 'actif'
            ]
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        $this->command->info('✅ 9 utilisateurs créés avec succès');
        $this->command->info('🔑 Comptes de test disponibles :');
        $this->command->info('   Super Admin: superadmin@plan.gouv.ci / SuperAdmin@2024');
        $this->command->info('   Admin MFFE: admin@mffe.gouv.ci / AdminMffe@2024');
        $this->command->info('   Saisie Plan: saisie@plan.gouv.ci / SaisiePlan@2024');
    }
}