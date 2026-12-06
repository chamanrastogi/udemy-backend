<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'project', 'review', 'exerience', 'image'])]
class GatewayTwo extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'gate_way_twos';

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = ['image_url'];

    /**
     * Get the publicly accessible URL for the image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return asset('storage/'.ltrim($this->image, '/'));
    }
}
