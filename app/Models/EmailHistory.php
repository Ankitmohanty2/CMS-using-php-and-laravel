<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class EmailHistory extends Model
{
    protected $fillable = [
        'user_id', 'email_template_id', 'to_email', 'cc', 'bcc',
        'subject', 'body', 'status', 'error_message',
        'emailable_type', 'emailable_id', 'sent_at',
    ];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(EmailTemplate::class, 'email_template_id');
    }

    public function emailable(): MorphTo
    {
        return $this->morphTo();
    }
}
