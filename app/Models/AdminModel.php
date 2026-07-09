<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminModel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin_models';

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'photo_profile',
        'email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * URL foto profil admin, fallback ke avatar default kalau kosong.
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_profile
            ? asset('storage/' . $this->photo_profile)
            : asset('images/default-admin.png');
    }
}
