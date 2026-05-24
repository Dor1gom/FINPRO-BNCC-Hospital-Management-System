<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\MedicalRecord;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics
     */
    public function index()
    {
        // ── Total Data ──────────────────────────────────────────────────
        $totalDoctors   = Doctor::count();
        $totalPatients  = Patient::count();
        $totalAppointments = Appointment::count();
        $totalMedicalRecords = MedicalRecord::count();

        // ── Appointment Statistics (per dokter bulan ini) ───────────────
        $appointmentStats = DB::table('appointments as a')
            ->join('doctors as d',   'a.doctor_id', '=', 'd.id')
            ->join('users as u',     'd.user_id',   '=', 'u.id')
            ->whereYear('a.appointment_date',  now()->year)
            ->whereMonth('a.appointment_date', now()->month)
            ->select(
                'u.name as doctor_name',
                'd.specialization',
                DB::raw('COUNT(*) as total_appointments'),
                DB::raw("SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled"),
                DB::raw("SUM(CASE WHEN a.status = 'pending'   THEN 1 ELSE 0 END) as pending")
            )
            ->groupBy('d.id', 'u.name', 'd.specialization')
            ->orderByDesc('total_appointments')
            ->get();

        // ── Upcoming Appointments Today ──────────────────────────────────
        $todayAppointments = Appointment::with(['doctor.user', 'patient.user', 'schedule'])
            ->whereDate('appointment_date', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        // ── Recent Medical Records ───────────────────────────────────────
        $recentRecords = MedicalRecord::with(['doctor.user', 'appointment.patient.user'])
            ->latest()
            ->limit(5)
            ->get();

        // ── Doctors without schedule ─────────────────────────────────────
        $doctorsWithoutSchedule = Doctor::with('user')
            ->doesntHave('schedules')
            ->count();

        return view('dashboard', compact(
            'totalDoctors',
            'totalPatients',
            'totalAppointments',
            'totalMedicalRecords',
            'appointmentStats',
            'todayAppointments',
            'recentRecords',
            'doctorsWithoutSchedule'
        ));
    }

    /**
     * Monthly appointment chart data (for AJAX/Chart.js)
     */
    public function monthlyAppointments()
    {
        $data = DB::table('appointments')
            ->select(
                DB::raw('DATE(appointment_date) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('appointment_date', now()->year)
            ->whereMonth('appointment_date', now()->month)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }

    /**
     * Appointment status distribution
     */
    public function statusDistribution()
    {
        $data = DB::table('appointments')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return response()->json($data);
    }
}