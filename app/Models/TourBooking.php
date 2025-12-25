<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourBooking extends Model
{
    protected $fillable = [
        'name','email','phone','destination','price','date','persons','message'
    ];
}
