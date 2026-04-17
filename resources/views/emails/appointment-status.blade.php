@component('mail::message')
# Appointment Status Updated

Hi **{{ $appointment->user->name }}**,

Your appointment for **{{ $appointment->pet->name }}** has been updated.

---

**Current Status:**

@component('mail::panel')
**{{ strtoupper($appointment->status) }}**
@if($appointment->status === 'confirmed')
— Your appointment is confirmed and ready. Please arrive on time.
@elseif($appointment->status === 'completed')
— Your grooming session is complete. Thank you for visiting PawCare!
@elseif($appointment->status === 'cancelled')
— Your appointment has been cancelled. Please contact us if you have questions.
@else
— Awaiting confirmation from our team.
@endif
@endcomponent

---

**Appointment Details**

| | |
|---|---|
| **Service** | {{ ucfirst($appointment->service_type) }} |
| **Date** | {{ $appointment->appointment_date->format('F j, Y') }} |
| **Time** | {{ $appointment->formatted_appointment_time }} |
| **Pet** | {{ $appointment->pet->name }} |

@component('mail::button', ['url' => route('appointments.show', $appointment), 'color' => 'green'])
View Appointment
@endcomponent

Thank you,
**PawCare Team** 🐾
@endcomponent
