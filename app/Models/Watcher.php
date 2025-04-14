<?php

namespace App\Models;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Watcher extends Authenticatable
{
    use HasFactory , Notifiable;

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'watcher_id', 'id');
    }
    
    public function admin(){
        return $this->hasMany(Admin::class);
    }

}
