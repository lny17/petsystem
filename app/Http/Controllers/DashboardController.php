<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user         = $this->currentUser();
        $userId       = $user->getKey();
        $isManagement = $user->isAdmin() || $user->isStaff();

        $baseAppointments = Appointment::query();
        $basePets         = Pet::query();

        if (!$isManagement) {
            $baseAppointments->where('user_id', $userId);
            $basePets->where('user_id', $userId);
        }

        $stats = [
            'pets'         => (clone $basePets)->count(),
            'appointments' => (clone $baseAppointments)->count(),
            'pending'      => (clone $baseAppointments)->where('status', 'pending')->count(),
            'completed'    => (clone $baseAppointments)->where('status', 'completed')->count(),
        ];

        if ($isManagement) {
            $stats['customers'] = User::where('role', 'customer')->count();
            $stats['reports']   = Report::count();
        }

        $recentAppointments = Appointment::with(['pet', 'user', 'staff'])
            ->when(!$isManagement, fn ($q) => $q->where('user_id', $userId))
            ->latest()
            ->take(5)
            ->get();

        $monthlyPerformance = $this->monthlyPerformance($isManagement, $userId);

        return view('dashboard', compact('stats', 'recentAppointments', 'monthlyPerformance', 'isManagement'));
    }

    protected function monthlyPerformance(bool $isManagement, int $userId)
    {
        $driver = DB::getDriverName();

        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', appointment_date)"
            : "DATE_FORMAT(appointment_date, '%Y-%m')";

        return Appointment::query()
            ->selectRaw("{$monthExpr} as period")
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->when(!$isManagement, fn ($q) => $q->where('user_id', $userId))
            ->groupBy('period')
            ->orderByDesc('period')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();
    }
}
