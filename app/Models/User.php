<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Blog\Comment;
use App\Models\Blog\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use  HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'gender',
        'birth_date',
        'photo',
        'status',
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
            'password' => 'hashed',
            'birth_date' => 'date',

        ];
    }

    protected $casts = [

    ];

    // Relation avec Student
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // Relation avec les notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'creator_id');
    }

    // Vérifie si l'utilisateur est administrateur
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }



    // Relation avec les rôles// app/Models/User.php
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            if ($user->posts()->exists()) {
                // Option 1: Transférer les posts à un admin
                $user->posts()->update(['author_id' => 1]);

                // Option 2: Empêcher la suppression
                throw new \Exception('Impossible de supprimer un utilisateur avec des articles');
            }
        });
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }

    public function roles()
    {
        return $this->morphToMany(
            config('permission.models.role'),
            'model',
            config('permission.table_names.model_has_roles'),
            'model_id',
            'role_id'
        )->withTimestamps();
    }
}
