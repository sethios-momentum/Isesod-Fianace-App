<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    //
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
    ];

    // Relation avec les utilisateurs
    public function users()
    {
        return $this->morphedByMany(
            config('auth.providers.users.model'), // Généralement App\Models\User
            'model',
            config('permission.table_names.model_has_roles'),
            'role_id',
            'model_id'
        )->withTimestamps();
    }

    // Ajoutez ces méthodes si vous utilisez des fonctionnalités avancées
    public function getDisplayNameAttribute($value)
    {
        return $value ?? ucfirst(str_replace('_', ' ', $this->name));
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($role) {
            if ($role->users()->count() > 0) {
                throw new \Exception('Impossible de supprimer un rôle associé à des utilisateurs');
            }
        });

    }
}
