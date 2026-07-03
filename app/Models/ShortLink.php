<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ShortLink extends Model
{
    protected $fillable = [
        'user_id',
        'original_url',
        'code',
    ];

    protected static function booted(): void
    {
        static::creating(function (ShortLink $shortLink) {
            if (! $shortLink->code) {
                do {
                    $code = Str::random(6);
                } while (self::where('code', $code)->exists());

                $shortLink->code = $code;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(LinkVisit::class);
    }

    public function getShortUrlAttribute(): string
    {
        return route('short-links.redirect', $this->code);
    }
}