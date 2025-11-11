<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory;

    // Champs autorisés à être remplis en masse
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // si tu utilises le champ rôle
    ];

    // Champs à cacher lors de la conversion en JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relation : un utilisateur peut avoir plusieurs catégories
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    // Relation : un utilisateur peut avoir plusieurs ventes
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    // Vérifie si l'utilisateur est admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Vérifie si l'utilisateur est vendeur
    public function isVendeur()
    {
        return $this->role === 'vendeur';
    }

    // Mutator : hash automatique du mot de passe
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = Hash::make($value);
        }
    }
}
