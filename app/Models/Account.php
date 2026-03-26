<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = ['name', 'type', 'provider', 'provider_id', 'balance', 'currency'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
