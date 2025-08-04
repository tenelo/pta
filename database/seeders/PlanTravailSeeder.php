<?php
// database/seeders/PlanTravailSeeder.php

namespace Database\Seeders;

use App\Models\{PlanTravail, Organisation, User};
use Illuminate\Database\Seeder;

class PlanTravailSeeder extends Seeder
{
    public function run(): void
    {
        $mplan = Organisation::where('code', 'MPLAN')->first();
        $mffe = Organisation::where('code', 'MFFE')->first();
        $men = Organisation::where('code', 'MEN')->first();
        
        $superAdmin = User::where('email', 'superadmin@plan.gouv.ci')->first();
        $adminMffe = User::where('email', 'admin@mffe.gouv.ci')->first();
        $adminMen = User::where('email', 'admin@men.gouv.ci')->first();

        $plansTravail = [
            // Plan de travail Ministère du Plan (Coordinateur)
            [
                'organisation_id' => $mplan->id,
                'annee' => 2024,
                'titre' => 'PLAN DE TRAVAIL ANNUEL (PTA) 2024 - COORDINATION NATIONALE',
                'description' => 'Plan de coordination et supervision des PTA de tous les ministères pour l\'année 2024',
                'statut' => 'valide',
                'date_debut' => '2024-01-01',
                'date_fin' => '2024-12-31',
                'created_by' => $superAdmin->id,
                'validated_by' => $superAdmin->id,
                'validated_at' => now(),
            ],
            
            // Plan de travail MFFE
            [
                'organisation_id' => $mffe->id,
                'annee' => 2024,
                'titre' => 'PLAN DE TRAVAIL ANNUEL (PTA) 2024',
                'description' => 'Plan de travail annuel du Ministère de la Femme, de la Famille et de l\'Enfant pour l\'année 2024',
                'statut' => 'en_cours',
                'date_debut' => '2024-01-01',
                'date_fin' => '2024-12-31',
                'created_by' => $adminMffe->id,
            ],
            
            // Plan de travail MEN
            [
                'organisation_id' => $men->id,
                'annee' => 2024,
                'titre' => 'PLAN DE TRAVAIL ANNUEL (PTA) 2024',
                'description' => 'Plan de travail annuel du Ministère de l\'Éducation Nationale pour l\'année 2024',
                'statut' => 'brouillon',
                'date_debut' => '2024-01-01',
                'date_fin' => '2024-12-31',
                'created_by' => $adminMen->id,
            ],
            
            // Plans pour 2025
            [
                'organisation_id' => $mplan->id,
                'annee' => 2025,
                'titre' => 'PLAN DE TRAVAIL ANNUEL (PTA) 2025 - COORDINATION NATIONALE',
                'description' => 'Plan de coordination et supervision des PTA de tous les ministères pour l\'année 2025',
                'statut' => 'brouillon',
                'date_debut' => '2025-01-01',
                'date_fin' => '2025-12-31',
                'created_by' => $superAdmin->id,
            ]
        ];

        foreach ($plansTravail as $planData) {
            // Vérifier si le plan existe déjà pour éviter les doublons
            $existant = PlanTravail::where('organisation_id', $planData['organisation_id'])
                                  ->where('annee', $planData['annee'])
                                  ->first();
            
            if (!$existant) {
                PlanTravail::create($planData);
            }
        }

        $this->command->info('✅ Plans de travail créés avec succès');
    }
}