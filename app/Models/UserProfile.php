<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    // Permite preencher esses campos via formulário
    protected $fillable = ['nome', 'email'];
}