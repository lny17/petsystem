<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $reports = Report::with('generator')->latest()->paginate(10);

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function generate(Request $request)
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        $validated = $request->validate([
            'type'       => 'required|in:appointment,pet,revenue',
            'start_date' => 'required_if:type,appointment,revenue|nullable|date',
            'end_date'   => 'required_if:type,appointment,revenue|nullable|date|after_or_equal:start_date',
        ]);

        $data  = [];
        $title = '';

        switch ($validated['type']) {
            case 'appointment':
                $data  = $this->generateAppointmentReport($validated);
                $title = 'Appointment Report';
                break;
            case 'pet':
                $data  = $this->generatePetReport();
                $title = 'Pet Registration Report';
                break;
            case 'revenue':
                $data  = $this->generateRevenueReport($validated);
                $title = 'Revenue Report';
                break;
        }

        $report = Report::create([
            'generated_by' => $userId,
            'title'        => $title,
            'description'  => $this->buildDescription($validated),
            'data'         => $data,
            'type'         => $validated['type'],
        ]);

        $pdf      = Pdf::loadView('reports.pdf', compact('report', 'data'))->setPaper('a4');
        $filename = 'report-' . $report->getKey() . '.pdf';
        $path     = public_path('reports/' . $filename);

        if (!file_exists(public_path('reports'))) {
            mkdir(public_path('reports'), 0755, true);
        }

        $pdf->save($path);
        $report->update(['file_path' => 'reports/' . $filename]);

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Report generated and PDF saved successfully!');
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    public function download(Report $report)
    {
        $filePathAttribute = $report->getAttribute('file_path');
        $filePath = is_string($filePathAttribute) ? public_path($filePathAttribute) : '';

        if ($filePath !== '' && file_exists($filePath)) {
            return response()->download($filePath);
        }

        return redirect()->back()->with('error', 'PDF file not found. Please regenerate the report.');
    }

    public function viewPDF(Report $report)
    {
        $filePathAttribute = $report->getAttribute('file_path');
        $filePath = is_string($filePathAttribute) ? public_path($filePathAttribute) : '';

        if ($filePath !== '' && file_exists($filePath)) {
            return response()->file($filePath);
        }

        return redirect()->back()->with('error', 'PDF file not found.');
    }

    protected function generateAppointmentReport(array $validated): array
    {
        return Appointment::with(['pet', 'user', 'staff'])
            ->whereBetween('appointment_date', [$validated['start_date'], $validated['end_date']])
            ->get()
            ->toArray();
    }

    protected function generatePetReport(): array
    {
        return [
            'total_pets'    => DB::table('pets')->count(),
            'pets_by_type'  => DB::table('pets')
                ->select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get(),
            'pets_by_owner' => DB::table('pets')
                ->join('users', 'pets.user_id', '=', 'users.id')
                ->select('users.name', DB::raw('count(*) as total'))
                ->groupBy('users.name')
                ->orderByDesc('total')
                ->limit(10)
                ->get(),
            'recent_pets'   => DB::table('pets')
                ->orderByDesc('created_at')
                ->limit(10)
                ->get(),
        ];
    }

    protected function generateRevenueReport(array $validated): array
    {
        $prices = ['grooming' => 500, 'bath' => 250, 'haircut' => 400];

        $completed = Appointment::where('status', 'completed')
            ->whereBetween('appointment_date', [$validated['start_date'], $validated['end_date']])
            ->get();

        $totalRevenue = $completed->sum(fn ($apt) => $prices[(string) $apt->getAttribute('service_type')] ?? 0);

        return [
            'period'            => ['start' => $validated['start_date'], 'end' => $validated['end_date']],
            'total_appointments'=> $completed->count(),
            'total_revenue'     => $totalRevenue,
            'service_totals'    => $completed->groupBy('service_type')->map(function ($group, $service) use ($prices) {
                return [
                    'service'      => $service,
                    'appointments' => $group->count(),
                    'revenue'      => ($prices[$service] ?? 0) * $group->count(),
                ];
            })->values(),
        ];
    }

    protected function buildDescription(array $validated): string
    {
        return match ($validated['type']) {
            'pet'         => 'Snapshot of pet registrations, categories, and owner distribution.',
            'appointment' => "Appointments from {$validated['start_date']} to {$validated['end_date']}.",
            'revenue'     => "Completed services and estimated revenue from {$validated['start_date']} to {$validated['end_date']}.",
            default       => 'Generated report.',
        };
    }
}
