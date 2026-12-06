<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'subject', 'email', 'message'])]
class ContactPage extends Model
{
    //
}
