<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $records = MedicalRecord::with(['patient', 'doctor', 'medicines'])->latest()->get();
        return view('medical_records.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $medicines = Medicine::all();
        return view('medical_records.create', compact('patients', 'doctors', 'medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'diagnosis' => 'required',
            'treatment' => 'required',
            'medicines' => 'required|array',
        ]);

        $record = MedicalRecord::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'check_up_date' => now(),
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment,
        ]);

        // Menyimpan ke tabel pivot (prescriptions)
        foreach ($request->medicines as $medicineId) {
            $record->medicines()->attach($medicineId, [
                'dosage' => '3x1 Sehari', 
                'quantity' => 10,
            ]);
        }

        return redirect()->route('medical-records.index')->with('success', 'Data berhasil disimpan!');
    }

    public function downloadPdf($id)
    {
        $record = MedicalRecord::with(['patient', 'doctor', 'medicines'])->findOrFail($id);
        $pdf = Pdf::loadView('medical_records.pdf', compact('record'));
        return $pdf->download('Resep-'.$record->patient->name.'.pdf');
    }
}