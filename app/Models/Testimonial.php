<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    protected $fillable = ['name', 'designation', 'content', 'rating', 'initials', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['rating' => 'float', 'sort_order' => 'integer', 'is_active' => 'boolean'];
    }
}
