<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'image_path',
        'predicted_class',
        'confidence',
        'probabilities',
        'diagnosis_date',
        'notes',
        'doctor_review',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'probabilities' => 'array',
        'confidence' => 'float',
        'diagnosis_date' => 'datetime',
    ];

    /**
     * Get the user that owns the diagnosis.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include pending diagnoses.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include reviewed diagnoses.
     */
    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    /**
     * Check if confidence is high.
     */
    public function isHighConfidence()
    {
        return $this->confidence >= 80;
    }

    /**
     * Get formatted confidence percentage.
     */
    public function getConfidencePercentageAttribute()
    {
        return number_format($this->confidence, 2) . '%';
    }

    /**
     * Get image URL.
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
