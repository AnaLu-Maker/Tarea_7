<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['name', 'teacher', 'schedule'];

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function averageGrade(): ?float
    {
        return $this->activities()->avg('grade');
    }
}