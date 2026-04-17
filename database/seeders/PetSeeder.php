<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();

        $petTemplates = [
            [
                'name' => 'Max',
                'type' => 'dog',
                'breed' => 'Golden Retriever',
                'age' => 4,
                'medical_conditions' => 'Sensitive skin',
            ],
            [
                'name' => 'Luna',
                'type' => 'cat',
                'breed' => 'Persian',
                'age' => 3,
                'medical_conditions' => null,
            ],
            [
                'name' => 'Coco',
                'type' => 'dog',
                'breed' => 'Poodle',
                'age' => 2,
                'medical_conditions' => 'Requires hypoallergenic shampoo',
            ],
            [
                'name' => 'Milo',
                'type' => 'cat',
                'breed' => 'British Shorthair',
                'age' => 5,
                'medical_conditions' => null,
            ],
            [
                'name' => 'Buddy',
                'type' => 'dog',
                'breed' => 'Shih Tzu',
                'age' => 6,
                'medical_conditions' => 'Needs gentle handling',
            ],
        ];

        foreach ($customers as $customer) {
            foreach ($petTemplates as $petTemplate) {
                Pet::updateOrCreate(
                    [
                        'user_id' => $customer->getKey(),
                        'name' => $petTemplate['name'],
                    ],
                    [
                        'user_id' => $customer->getKey(),
                        'name' => $petTemplate['name'],
                        'type' => $petTemplate['type'],
                        'breed' => $petTemplate['breed'],
                        'age' => $petTemplate['age'],
                        'medical_conditions' => $petTemplate['medical_conditions'],
                    ]
                );
            }
        }
    }
}
