<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['name', 'first_name', 'last_name', 'email', 'phone', 'company', 'city', 'address', 'avatar', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The display name for the user, falling back to the legacy name column.
     */
    protected function displayName(): Attribute
    {
        return Attribute::get(function (mixed $value, array $attributes): string {
            $fullName = trim(($attributes['first_name'] ?? '').' '.($attributes['last_name'] ?? ''));

            return $fullName !== '' ? Str::headline($fullName) : (string) ($attributes['name'] ?? '');
        });
    }

    /**
     * The public URL of the user's avatar, or the theme's default avatar.
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->avatar
            ? Storage::url($this->avatar)
            : asset('backend/assets/images/users/profile.jpg'));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
