<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        if ($user->isAdmin() || $user->isStaff()) {
            $appointments = Appointment::with(['pet', 'user', 'staff'])->latest()->paginate(10);
        } else {
            $appointments = Appointment::with(['pet', 'staff'])
                ->where('user_id', $userId)
                ->latest()
                ->paginate(10);
        }

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        $pets  = Pet::where('user_id', $userId)->get();
        $staff = User::where('role', 'staff')->get();

        return view('appointments.create', compact('pets', 'staff'));
    }

    public function store(Request $request)
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        $validated = $request->validate([
            'pet_id'               => 'required|exists:pets,id',
            'appointment_date'     => 'required|date|after_or_equal:today',
            'appointment_time'     => 'required',
            'service_type'         => 'required|in:grooming,bath,haircut',
            'staff_id'             => 'nullable|exists:users,id',
            'special_instructions' => 'nullable|string|max:1000',
        ]);

        // Ensure pet belongs to the authenticated user
        $pet = Pet::whereKey($validated['pet_id'])
            ->where('user_id', $userId)
            ->firstOrFail();

        $appointment = Appointment::create([
            'pet_id'               => $pet->getKey(),
            'user_id'              => $userId,
            'staff_id'             => $validated['staff_id'] ?? null,
            'appointment_date'     => $validated['appointment_date'],
            'appointment_time'     => $validated['appointment_time'],
            'service_type'         => $validated['service_type'],
            'special_instructions' => $validated['special_instructions'] ?? null,
            'status'               => 'pending',
        ]);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Appointment booked successfully! A confirmation email has been sent.');
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $appointment->load(['pet', 'user', 'staff']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);

        $user = $this->currentUser();
        $userId = $user->getKey();

        if ($user->isAdmin() || $user->isStaff()) {
            $pets = Pet::with('user')->get();
        } else {
            $pets = Pet::where('user_id', $userId)->get();
        }

        $staff = User::where('role', 'staff')->get();

        return view('appointments.edit', compact('appointment', 'pets', 'staff'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $user = $this->currentUser();
        $userId = $user->getKey();

        $validated = $request->validate([
            'pet_id'               => 'required|exists:pets,id',
            'appointment_date'     => 'required|date',
            'appointment_time'     => 'required',
            'service_type'         => 'required|in:grooming,bath,haircut',
            'staff_id'             => 'nullable|exists:users,id',
            'status'               => 'required|in:pending,confirmed,completed,cancelled',
            'special_instructions' => 'nullable|string|max:1000',
        ]);

        if (!$user->isAdmin() && !$user->isStaff()) {
            Pet::whereKey($validated['pet_id'])
                ->where('user_id', $userId)
                ->firstOrFail();
        }

        $appointment->update([
            'pet_id'               => $validated['pet_id'],
            'appointment_date'     => $validated['appointment_date'],
            'appointment_time'     => $validated['appointment_time'],
            'service_type'         => $validated['service_type'],
            'staff_id'             => $validated['staff_id'] ?? null,
            'special_instructions' => $validated['special_instructions'] ?? null,
            'status'               => $validated['status'],
        ]);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = $this->currentUser();

        if (!$user->isAdmin() && !$user->isStaff()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update(['status' => $validated['status']]);

        return response()->json(['success' => true]);
    }

    public function generatePDF(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $appointment->load(['pet', 'user', 'staff']);

        $pdf = Pdf::loadView('appointments.pdf', compact('appointment'))
            ->setPaper('a4');

        return $pdf->download('appointment-' . $appointment->getKey() . '.pdf');
    }

    public function complexQuery()
    {
        $driver = DB::getDriverName();

        $yearExpr  = $driver === 'sqlite' ? "strftime('%Y', appointment_date)"  : 'YEAR(appointment_date)';
        $monthExpr = $driver === 'sqlite' ? "strftime('%m', appointment_date)" : 'MONTH(appointment_date)';

        $statistics = DB::table('appointments')
            ->join('pets', 'appointments.pet_id', '=', 'pets.id')
            ->select(
                DB::raw("{$yearExpr} as year"),
                DB::raw("{$monthExpr} as month"),
                'service_type',
                DB::raw('COUNT(*) as total_appointments'),
                DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled")
            )
            ->groupBy('year', 'month', 'service_type')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $serviceBreakdown = DB::table('appointments')
            ->select('service_type')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->groupBy('service_type')
            ->orderByDesc('total')
            ->get();

        return view('appointments.statistics', compact('statistics', 'serviceBreakdown'));
    }

    protected function authorizeAccess(Appointment $appointment): void
    {
        $user = $this->currentUser();
        $userId = $user->getKey();
        $appointmentUserId = (int) $appointment->getAttribute('user_id');

        if (
            !$user->isAdmin() &&
            !$user->isStaff() &&
            $appointmentUserId !== $userId
        ) {
            abort(403, 'You do not have access to this appointment.');
        }
    }
}
