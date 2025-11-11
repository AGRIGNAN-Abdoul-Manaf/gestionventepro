<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['marque','modele','price','category_id','stock'];
    public function category(){ return $this->belongsTo(Category::class); }
    public function orderLines(){ return $this->hasMany(OrderLine::class); }
}
