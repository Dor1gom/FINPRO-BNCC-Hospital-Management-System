<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display all doctors with their schedules (LEFT JOIN example)
     */
    public function index()
    {
        // LEFT JOIN — dokter tetap muncul meski belum ada jadwal
        $doctors = Doctor::with(['user', 'schedules'])
            ->get()
            ->map(function ($doctor) {
                return [
                    'id'             => $doctor->id,
                    'name'           => $doctor->user->name,
                    'specialization' => $doctor->specialization,
                    'phone'          => $doctor->phone,
                    'has_schedule'   => $doctor->schedules->isNotEmpty(),
                    'schedules'      => $doctor->schedules,
                ];
            });

        return view('doctors.index', compact('doctors'));
    }

    /**
     * Doctors without any schedule
     */
    public function withoutSchedule()
    {
        $doctors = Doctor::with('user')
            ->doesntHave('schedules')
            ->get();

        return view('doctors.without-schedule', compact('doctors'));
    }

    /**
     * Show the form for creating a new doctor
     */
    public function create()
    {
        return view('doctors.create');
    }

    /**
     * Store a newly created doctor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'        => 'required|exists:users,id|unique:doctors,user_id',
            'specialization' => 'required|string|max:100',
            'phone'          => 'nullable|string|max:20',
            'photo'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('doctors', 'public');
        }

        Doctor::create($validated);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor created successfully');
    }

    /**
     * Display the specified doctor
     */
    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'schedules', 'appointments.patient.user']);
        return view('doctors.show', compact('doctor'));
    }
}