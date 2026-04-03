<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaunchpadMessage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'role',
        'content',
        'step',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (LaunchpadMessage $message) {
            if (is_null($message->created_at)) {
                $message->created_at = now();
            }
        });
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(LaunchpadSession::class, 'session_id');
    }

    public function toClaudeFormat(): array
    {
        return [
            'role' => $this->role,
            'content' => $this->content,
        ];
    }
}
