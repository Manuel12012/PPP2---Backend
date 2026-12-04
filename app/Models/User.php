<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use Notifiable;
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'telefono',
        'cargo',
        'estado',
        'github_id',
        'github_username',
        'github_avatar',
        'github_token'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(
            Recommendation::class,
            'created_by'
        );
    }
}
