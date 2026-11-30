<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use  HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the diagnoses for the user.
     */
    public function diagnoses()
    {
        return $this->hasMany(Diagnosis::class);
    }

    /**
     * Get the medical history for the user.
     */
    public function medicalHistory()
    {
        return $this->hasMany(MedicalHistory::class);
    }

    /**
     * Get the activity logs for the user.
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Update last login timestamp.
     */
    /**public function updateLastLogin()
    {
        $this->last_login = now();
        $this->save();
    }**/

    /**
     * Check if user has any diagnoses.
     */
    public function hasDiagnoses()
    {
        return $this->diagnoses()->exists();
    }

    /**
     * Get latest diagnosis.
     */
    public function latestDiagnosis()
    {
        return $this->diagnoses()->latest('diagnosis_date')->first();
    }
}
