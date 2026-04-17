<?php

namespace App\Observers;

use App\Mail\AppointmentConfirmation;
use App\Mail\AppointmentStatusUpdate;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $appointment->loadMissing(['pet', 'user', 'staff']);

        $appointment->generateQRCode();

        $user = $appointment->getRelation('user');
        $email = $this->resolveUserEmail($user);

        if ($email === null) {
            return;
        }

        try {
            Mail::to($email)->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            Log::warning('Appointment confirmation email failed: ' . $e->getMessage());
        }
    }

    public function updated(Appointment $appointment): void
    {
        $appointment->loadMissing(['pet', 'user', 'staff']);

        if ($appointment->wasChanged(['appointment_date', 'appointment_time', 'service_type', 'status', 'pet_id'])) {
            $appointment->generateQRCode();
        }

        if (!$appointment->wasChanged('status')) {
            return;
        }

        $user = $appointment->getRelation('user');
        $email = $this->resolveUserEmail($user);

        if ($email === null) {
            return;
        }

        try {
            Mail::to($email)->send(new AppointmentStatusUpdate($appointment));
        } catch (\Exception $e) {
            Log::warning('Appointment status email failed: ' . $e->getMessage());
        }
    }

    protected function resolveUserEmail(mixed $user): ?string
    {
        if (!$user instanceof User) {
            return null;
        }

        $email = $user->getAttribute('email');

        return is_string($email) && $email !== '' ? $email : null;
    }
}
