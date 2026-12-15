<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    protected $fillable = [
        'nomor_resep',
        'doctor_id',
        'patient_id',
        'user_id',
        'tanggal_resep',
        'catatan',
    ];

    protected $casts = [
        'tanggal_resep' => 'date',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class)->orderBy('urutan');
    }

    public static function generateNomorResep(): string
    {
        $year = now()->format('Y');
        $prefix = "RX-{$year}-";

        $last = static::where('nomor_resep', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last) {
            $lastNumber = (int) substr($last->nomor_resep, strlen($prefix));
            $next = $lastNumber + 1;
        }

        return $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
