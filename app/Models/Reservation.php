<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $table = 'reservation';
    protected $primaryKey = 'id';
    protected $fillable = [ 'name','email','ville','caracteristique','option','telephone'];
}
