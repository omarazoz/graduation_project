<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    public function carCam()
    {
        return $this->belongsTo(CarCam::class);
    }

    public function watcher()
    {
        return $this->belongsTo(Watcher::class);
    }


}

