<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Volunteer extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'national_id', 'address'];

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }
}