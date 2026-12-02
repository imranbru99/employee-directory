<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffCard extends Model
{
    protected $table = 'staff_cards';

    protected $fillable = ['name', 'role', 'desk', 'joined_on'];

    protected $casts = ['joined_on' => 'date'];
}
