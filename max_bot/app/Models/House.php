<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'agent_id',
        'property_type',
        'price',
        'description',
        'images',
        'state',
        'lga',
        'area',
        'available',
        'contact',
        'approved',
        'agent_user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'array',
        'images' => 'array',
        'available' => 'boolean',
        'approved' => 'boolean',
    ];

    /**
     * Get the agent that owns the house.
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_user_id');
    }

    /**
     * Get the formatted total price.
     */
    public function getTotalPriceAttribute()
    {
        return $this->price['total'] ?? '0';
    }

    /**
     * Get the property location.
     */
    public function getLocationAttribute()
    {
        return $this->area . ', ' . $this->lga . ', ' . $this->state;
    }
}