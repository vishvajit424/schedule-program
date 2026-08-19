<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
     protected $fillable = [ 'fullname','email','phone_no', 'country', 'profile_img'];
}
