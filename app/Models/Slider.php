<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'slider_name', 'desktop_image', 'mobile_image', 'image_link', 'title', 'subtitle', 'description',
        'button_1', 'button_1_link', 'button_2', 'button_2_link', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }
}
