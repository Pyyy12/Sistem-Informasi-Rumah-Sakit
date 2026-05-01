<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medicine extends Model
{
    protected $fillable = ['name', 'type', 'stock', 'price'];

    // Relasi Many-to-Many ke MedicalRecord melalui tabel pivot prescriptions
    public function medicalRecords(): BelongsToMany
    {
        return $this->belongsToMany(MedicalRecord::class, 'prescriptions')
                    ->withPivot('dosage', 'quantity')
                    ->withTimestamps();
    }
}