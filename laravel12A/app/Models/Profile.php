<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['nama', 'nrp', 'email', 'jurusan', 'deskripsi', 'foto'];
}