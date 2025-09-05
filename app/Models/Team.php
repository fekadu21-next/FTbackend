<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'description'];

    // All users in the team
    public function users()
    {
        return $this->hasMany(User::class, 'team_id')->with('role');
    }

    // Only the leader
    public function leader()
    {
        return $this->hasOne(User::class, 'team_id')
                    ->whereHas('role', fn($q) => $q->where('id', 2)) // role_id 2 = Leader
                    ->with('role');
    }
}
