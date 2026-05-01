<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MedicalRecord extends Model
{
    protected $fillable = ['patient_id', 'doctor_id', 'check_up_date', 'diagnosis', 'treatment'];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Mengambil daftar obat yang ada di dalam rekam medis ini
    public function medicines(): BelongsToMany
    {
        return $this->belongsToMany(Medicine::class, 'prescriptions')
                    ->withPivot('dosage', 'quantity')
                    ->withTimestamps();
    }
}