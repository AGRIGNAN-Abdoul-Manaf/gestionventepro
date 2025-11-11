<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['date','totalAmount','paymentMethod','statut','user_id','client_id'];
    protected $dates = ['date'];

    public function orderLines(){ return $this->hasMany(OrderLine::class); }
    public function user(){ return $this->belongsTo(User::class); }
    public function client(){ return $this->belongsTo(Client::class); }
}
