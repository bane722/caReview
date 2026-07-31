<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'profile_picture'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $appends = ['profile_picture_url'];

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

    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            return str_starts_with($this->profile_picture, '/') ? $this->profile_picture : '/' . $this->profile_picture;
        }

        $extensions = ['png', 'jpg', 'jpeg', 'webp', 'gif'];
        foreach ($extensions as $ext) {
            $path = "profiles/{$this->id}.{$ext}";
            if (file_exists(public_path($path))) {
                return '/' . $path;
            }
        }

        return null;
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
