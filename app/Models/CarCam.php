<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarCam extends Model
{
    use HasFactory;



    public function user(){
        return $this->belongsTo(User::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'cams_ip', 'car_cams_ip');
    }
}
