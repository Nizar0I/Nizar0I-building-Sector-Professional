<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profess extends Model
{
    use HasFactory;
    // protected $fillable = [
    //     'name','email','adresse','password','experience','telephone',
    // ];
    public $timestamps = true;

    protected $table = 'professs';
    protected $primaryKey = 'id';
    protected $fillable = [ 'name','email','adresse','password','experience','telephone'];




}
