<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'experience_years',
        'bio',
        'work_type',
        'nationality',
        'national_number',
        'service_areas',
        'work_permit_path',
        'permit_expiry_date',
        'application_status',
        'applied_at',
        'rejection_reason',
    ];

    protected $hidden = ['national_number'];

    protected $casts = ['national_number' => 'encrypted', 'service_areas' => 'array'];

    public static function normalizeArea(string $area): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $area) ?? $area));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
