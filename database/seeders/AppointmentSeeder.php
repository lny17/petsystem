<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::where('role', 'staff')->first();

        if ($staff === null) {
            return;
        }

        $appointmentTemplates = [
            'Max' => [
                'appointment_date' => '2026-04-20',
                'appointment_time' => '09:00:00',
                'service_type' => 'grooming',
                'status' => 'confirmed',
                'special_instructions' => 'Use oatmeal shampoo.',
            ],
            'Luna' => [
                'appointment_date' => '2026-04-21',
                'appointment_time' => '11:30:00',
                'service_type' => 'bath',
                'status' => 'pending',
                'special_instructions' => 'Keep away from dryers for too long.',
            ],
            'Coco' => [
                'appointment_date' => '2026-04-22',
                'appointment_time' => '14:00:00',
                'service_type' => 'haircut',
                'status' => 'completed',
                'special_instructions' => 'Trim around paws.',
            ],
            'Milo' => [
                'appointment_date' => '2026-04-23',
                'appointment_time' => '10:15:00',
                'service_type' => 'bath',
                'status' => 'cancelled',
                'special_instructions' => 'Owner may reschedule.',
            ],
            'Buddy' => [
                'appointment_date' => '2026-04-24',
                'appointment_time' => '15:45:00',
                'service_type' => 'grooming',
                'status' => 'confirmed',
                'special_instructions' => 'Handle gently around ears.',
            ],
        ];

        $pets = Pet::query()
            ->whereIn('name', array_keys($appointmentTemplates))
            ->get();

        Appointment::withoutEvents(function () use ($appointmentTemplates, $pets, $staff): void {
            foreach ($pets as $pet) {
                $petName = (string) $pet->getAttribute('name');
                $template = $appointmentTemplates[$petName] ?? null;

                if ($template === null) {
                    continue;
                }

                $appointment = Appointment::updateOrCreate(
                    [
                        'pet_id' => $pet->getKey(),
                        'appointment_date' => $template['appointment_date'],
                        'appointment_time' => $template['appointment_time'],
                    ],
                    [
                        'user_id' => (int) $pet->getAttribute('user_id'),
                        'staff_id' => $staff->getKey(),
                        'service_type' => $template['service_type'],
                        'special_instructions' => $template['special_instructions'],
                        'status' => $template['status'],
                    ]
                );

                $appointment->loadMissing(['pet', 'user', 'staff']);
                $appointment->generateQRCode();
            }
        });
    }
}
