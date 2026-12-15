<?php

namespace App\Models;

use App\Models\Watcher;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory , Notifiable;

    public function watcher(){
        return $this->hasMany(Watcher::class);
    }
}
