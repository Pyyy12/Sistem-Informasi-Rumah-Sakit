<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:patients',
            'gender' => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address' => 'required',
            'phone' => 'required',
        ]);

        Patient::create($validated);
        return redirect()->back()->with('success', 'Pasien berhasil didaftarkan.');
    }
}