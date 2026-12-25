<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_principal_admin',
        'is_super_admin',
        'code_course_access_granted_at',
        'code_course_access_granted_by',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'code_course_access_granted_at' => 'datetime',
            'password' => 'hashed',
        ];

    }


public function scopeAdmins($query)
{
    return $query->where(function ($q) {
        $q->where('is_super_admin', true)
          ->orWhere('is_principal_admin', true)
          ->orWhere('is_admin', true);
    });
}

public function getIsAdminPrincipalAttribute(): bool
{
    return (bool) $this->is_principal_admin;
}

public function isSuperAdmin(): bool
{
    return $this->is_super_admin;
}

public function isPrincipalAdmin(): bool
{
    return !$this->is_super_admin && $this->is_principal_admin;
}

public function client()
{
    return $this->hasOne(Client::class);
}

public function codeCourseGrantor()
{
    return $this->belongsTo(User::class, 'code_course_access_granted_by');
}

public function codeExerciseAttempts()
{
    return $this->hasMany(CodeExerciseAttempt::class);
}

public function isAdmin(): bool
{
    return !$this->is_super_admin && !$this->is_principal_admin && $this->is_admin;
}

public function isAnyAdmin(): bool
{
    return $this->isSuperAdmin() || $this->isPrincipalAdmin() || $this->isAdmin();
}

public function canManageCodeCourse(): bool
{
    return $this->isAnyAdmin();
}

public function hasPaidCodeCourseEligibility(): bool
{
    if ($this->isAnyAdmin()) {
        return false;
    }

    $client = $this->relationLoaded('client')
        ? $this->client
        : $this->client()->first();

    if (!$client) {
        return false;
    }

    return $client->contrats()
        ->whereNotNull('montant_encaisse')
        ->where('montant_encaisse', '>', 0)
        ->exists();
}

public function hasGrantedCodeCourseAccess(): bool
{
    return !is_null($this->code_course_access_granted_at);
}

public function canAccessCodeCoursePage(): bool
{
    if ($this->canManageCodeCourse()) {
        return true;
    }

    return $this->hasGrantedCodeCourseAccess() && $this->hasPaidCodeCourseEligibility();
}

public function getAvatarUrlAttribute()
{
    return $this->profile_photo
        ? asset('storage/' . $this->profile_photo)
        : asset('images/default-avatar.png');
}

public function contratsCrees()
{
    return $this->hasMany(Contrat::class, 'created_by');
}




}
