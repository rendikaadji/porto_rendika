<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'short_name', 'role', 'email', 'avatar', 'bio', 'cv_name'])]
class Profile extends Model
{
    protected $table = 'profiles';
}
