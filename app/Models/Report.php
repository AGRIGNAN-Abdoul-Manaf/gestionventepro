<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'dateGeneran', // date du rapport
        'title',       // titre du rapport
        'content',     // contenu ou description
    ];

    // Relation avec les ventes si besoin
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
