<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id'];

    
    public function getAuthPassword()
    {
        return $this->sandi;
    }
}