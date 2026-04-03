<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class LaunchpadSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'stripe_payment_id',
        'name',
        'email',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (LaunchpadSession $session) {
            if (empty($session->token)) {
                $session->token = (string) Str::uuid();
            }
        });
    }

    public function messages(): HasMany
    {
        return $this->hasMany(LaunchpadMessage::class, 'session_id')->orderBy('created_at');
    }

    public function markCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
