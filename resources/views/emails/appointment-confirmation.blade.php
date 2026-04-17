@component('mail::message')
# Appointment Confirmed 🐾

Hi **{{ $appointment->user->name }}**,

Your grooming appointment for **{{ $appointment->pet->name }}** has been successfully booked. We look forward to seeing you!

---

**Appointment Details**

| | |
|---|---|
| **Service** | {{ ucfirst($appointment->service_type) }} |
| **Date** | {{ $appointment->appointment_date->format('F j, Y') }} |
| **Time** | {{ $appointment->formatted_appointment_time }} |
| **Status** | {{ ucfirst($appointment->status) }} |
| **Pet** | {{ $appointment->pet->name }} ({{ ucfirst($appointment->pet->type) }}) |
| **Staff** | {{ $appointment->staff->name ?? 'Will be assigned' }} |

@if($appointment->special_instructions)
**Special Instructions:** {{ $appointment->special_instructions }}
@endif

@component('mail::button', ['url' => route('appointments.show', $appointment), 'color' => 'green'])
View Appointment
@endcomponent

If you need to make any changes, please contact us or edit your booking from your dashboard.

Thank you for choosing **PawCare**! 🐾

Best regards,
The PawCare Team
@endcomponent
