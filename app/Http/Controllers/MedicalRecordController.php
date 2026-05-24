<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    /**
     * Display medical records report (COMPLEX JOIN example)
     */
    public function report()
    {
        // ── Cara 1: Eloquent ORM (lebih idiomatis) ─────────────────────
        $records = MedicalRecord::with([
                'doctor.user',
                'appointment.patient.user',
                'appointment.schedule',
                'files',
            ])
            ->latest()
            ->get();

        return view('medical-records.report', compact('records'));
    }

    /**
     * Medical records with raw SQL JOIN (alternative)
     */
    public function reportRaw()
    {
        // ── Cara 2: Raw SQL Query ───────────────────────────────────────
        $records = DB::select("
            SELECT
                mr.id                   AS record_id,
                mr.diagnosis,
                mr.prescription,
                mr.notes,
                mr.created_at           AS record_date,

                a.appointment_date,
                a.complaint,
                a.status                AS appointment_status,

                u_doc.name              AS doctor_name,
                d.specialization,

                u_pat.name              AS patient_name,
                pat.date_of_birth,
                pat.phone               AS patient_phone,

                TIMESTAMPDIFF(YEAR, pat.date_of_birth, a.appointment_date) AS age_at_visit

            FROM medical_records mr

            INNER JOIN appointments a   ON mr.appointment_id = a.id
            INNER JOIN doctors      d   ON mr.doctor_id       = d.id
            INNER JOIN users    u_doc   ON d.user_id           = u_doc.id
            INNER JOIN patients   pat   ON a.patient_id        = pat.id
            INNER JOIN users    u_pat   ON pat.user_id          = u_pat.id

            ORDER BY mr.created_at DESC
        ");

        return view('medical-records.report-raw', compact('records'));
    }

    /**
     * Store a newly created medical record
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id|unique:medical_records,appointment_id',
            'diagnosis'      => 'required|string',
            'prescription'   => 'nullable|string',
            'notes'          => 'nullable|string',
            'files.*'        => 'nullable|file|max:5120', // max 5MB per file
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);

        $record = MedicalRecord::create([
            'appointment_id' => $validated['appointment_id'],
            'doctor_id'      => $appointment->doctor_id,
            'diagnosis'      => $validated['diagnosis'],
            'prescription'   => $validated['prescription'] ?? null,
            'notes'          => $validated['notes'] ?? null,
        ]);

        // Upload files jika ada
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('medical-records', 'public');

                $record->files()->create([
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type'     => $file->getMimeType(),
                    'size'          => $file->getSize(),
                    'uploaded_by'   => auth()->id(),
                ]);
            }
        }

        // Update appointment status
        $appointment->update(['status' => 'completed']);

        return redirect()->route('medical-records.show', $record)
            ->with('success', 'Medical record created successfully');
    }

    /**
     * Display the specified medical record
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load([
            'doctor.user',
            'appointment.patient.user',
            'files.uploader',
        ]);

        return view('medical-records.show', compact('medicalRecord'));
    }

    /**
     * Patient history - all medical records for a specific patient
     */
    public function patientHistory($patientId)
    {
        $records = DB::table('appointments as a')
            ->join('doctors as d',               'a.doctor_id',        '=', 'd.id')
            ->join('users as u_doc',             'd.user_id',          '=', 'u_doc.id')
            ->leftJoin('medical_records as mr',  'mr.appointment_id',  '=', 'a.id')
            ->where('a.patient_id', $patientId)
            ->select(
                'a.id as appointment_id',
                'a.appointment_date',
                'a.status',
                'a.complaint',
                'u_doc.name as doctor_name',
                'd.specialization',
                'mr.diagnosis',
                'mr.prescription'
            )
            ->orderByDesc('a.appointment_date')
            ->get();

        return view('medical-records.patient-history', compact('records'));
    }
}