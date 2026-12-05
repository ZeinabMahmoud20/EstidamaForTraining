<?php

namespace App\Models;

use App\Enums\TraineeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model
{
    use HasFactory;
    protected $table = 'employers';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function trainees(): HasMany
    {
        return $this->hasMany(Trainee::class, 'employer_id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Trainee::class, 'employer_id')
            ->where('trainee_type', TraineeType::Employee->value);
    }
}
