<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }

    public function workingHours()
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function timeOffs()
    {
        return $this->hasMany(TimeOff::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
