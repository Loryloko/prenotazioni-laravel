<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeOff extends Model
{
    /** @use HasFactory<\Database\Factories\TimeOffFactory> */
    use HasFactory;
    protected $fillable = ['start_date', 'end_date', 'reason'];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
