<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'pen_name',
        'author_bio',
        'author_avatar',
        'social_links',
        'website_url',
        'author_tagline',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'social_links' => 'array',
    ];

    /**
     * Boot function from Laravel.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid()->toString();
            }
        });
    }

    /**
     * Get the author's display name (pen name or regular name).
     */
    public function getAuthorNameAttribute()
    {
        return $this->pen_name ?: $this->name;
    }

    /**
     * Get the author's avatar (author_avatar or regular avatar).
     */
    public function getAuthorAvatarUrlAttribute()
    {
        if ($this->author_avatar) {
            return asset('storage/' . $this->author_avatar);
        }

        return $this->avatar ?: asset('images/default-avatar.svg');
    }

    /**
     * Check if the user has completed their author profile.
     */
    public function hasCompleteAuthorProfile()
    {
        return !empty($this->author_bio) && !empty($this->author_tagline);
    }

    /**
     * Get the posts for the user.
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    /**
     * Get the published posts for the user.
     */
    public function publishedPosts()
    {
        return $this->hasMany(Post::class, 'author_id')->published();
    }

    /**
     * Get the user's posts count.
     */
    public function getPostsCountAttribute()
    {
        return $this->posts()->count();
    }

    /**
     * Get the user's published posts count.
     */
    public function getPublishedPostsCountAttribute()
    {
        return $this->publishedPosts()->count();
    }

    /**
     * Get the user's draft posts count.
     */
    public function getDraftPostsCountAttribute()
    {
        return $this->posts()->where('status', 'draft')->count();
    }
}
