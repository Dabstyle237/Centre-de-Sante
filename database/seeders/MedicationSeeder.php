<?php

namespace Database\Seeders;

use App\Models\Medication;
use Illuminate\Database\Seeder;

class MedicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medications = [
            [
                'name' => 'Paracétamol 500 mg',
                'description' => 'Antalgique et antipyrétique. Utilisé pour traiter la douleur légère à modérée et la fièvre.',
                'quantity' => 500,
                'price' => 1.50,
                'expiration_date' => now()->addYear()->toDateString(),
                'min_stock' => 100,
                'supplier' => 'Pharma Distribution',
                'category' => 'Antalgique',
            ],
            [
                'name' => 'Amoxicilline 500 mg',
                'description' => 'Antibiotique de la famille des pénicillines, utilisé pour traiter diverses infections bactériennes.',
                'quantity' => 300,
                'price' => 4.20,
                'expiration_date' => now()->addMonths(18)->toDateString(),
                'min_stock' => 80,
                'supplier' => 'Medico Pharma',
                'category' => 'Antibiotique',
            ],
            [
                'name' => 'Ibuprofène 400 mg',
                'description' => 'Anti-inflammatoire non stéroïdien (AINS) utilisé pour traiter la douleur et l’inflammation.',
                'quantity' => 400,
                'price' => 2.30,
                'expiration_date' => now()->addYear()->toDateString(),
                'min_stock' => 80,
                'supplier' => 'Global Pharma',
                'category' => 'Antalgique / AINS',
            ],
            [
                'name' => 'Metformine 850 mg',
                'description' => 'Médicament antidiabétique utilisé dans le traitement du diabète de type 2.',
                'quantity' => 250,
                'price' => 6.50,
                'expiration_date' => now()->addYears(2)->toDateString(),
                'min_stock' => 60,
                'supplier' => 'HealthCare Labs',
                'category' => 'Antidiabétique',
            ],
            [
                'name' => 'Losartan 50 mg',
                'description' => 'Antihypertenseur utilisé pour traiter l’hypertension artérielle.',
                'quantity' => 200,
                'price' => 5.80,
                'expiration_date' => now()->addYears(2)->toDateString(),
                'min_stock' => 50,
                'supplier' => 'Cardio Pharma',
                'category' => 'Antihypertenseur',
            ],
            [
                'name' => 'Oméprazole 20 mg',
                'description' => 'Inhibiteur de la pompe à protons utilisé pour traiter le reflux gastro-œsophagien et les ulcères.',
                'quantity' => 350,
                'price' => 3.90,
                'expiration_date' => now()->addMonths(20)->toDateString(),
                'min_stock' => 70,
                'supplier' => 'Gastro Care',
                'category' => 'Gastro-entérologie',
            ],
            [
                'name' => 'Salbutamol inhalateur',
                'description' => 'Bronchodilatateur utilisé dans le traitement de l’asthme et des bronchospasmes.',
                'quantity' => 150,
                'price' => 8.20,
                'expiration_date' => now()->addYear()->toDateString(),
                'min_stock' => 40,
                'supplier' => 'Respira Medical',
                'category' => 'Pneumologie',
            ],
            [
                'name' => 'Céphalexine 500 mg',
                'description' => 'Antibiotique de la famille des céphalosporines, utilisé contre diverses infections bactériennes.',
                'quantity' => 220,
                'price' => 4.80,
                'expiration_date' => now()->addMonths(16)->toDateString(),
                'min_stock' => 60,
                'supplier' => 'BioMed Pharma',
                'category' => 'Antibiotique',
            ],
            [
                'name' => 'Furosémide 40 mg',
                'description' => 'Diurétique utilisé notamment en cas d’insuffisance cardiaque et d’œdèmes.',
                'quantity' => 180,
                'price' => 3.10,
                'expiration_date' => now()->addYears(2)->toDateString(),
                'min_stock' => 40,
                'supplier' => 'Cardio Pharma',
                'category' => 'Diurétique',
            ],
            [
                'name' => 'Vitamine B12 injectable',
                'description' => 'Utilisée dans le traitement des carences en vitamine B12.',
                'quantity' => 120,
                'price' => 7.40,
                'expiration_date' => now()->addYear()->toDateString(),
                'min_stock' => 30,
                'supplier' => 'Nutri Labs',
                'category' => 'Vitamines',
            ],
        ];

        foreach ($medications as $data) {
            Medication::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}


