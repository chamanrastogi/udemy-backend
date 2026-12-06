<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['email', 'phone', 'facebook', 'youtube', 'footer_message', 'address'])]
class SiteSetting extends Model
{
    //
}
