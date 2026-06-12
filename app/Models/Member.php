<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'members';   // Important: your table name is plural

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        // Add any other columns you have in members table
    ];

    /**
     * Relationship with Team
     * One member can belong to many teams
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class);
    }

    /**
     * Optional: To display name nicely in Filament and dropdowns
     */
    public function getNameAttribute($value)
    {
        return ucwords($value);   // Capitalize first letter of each word
    }
}

