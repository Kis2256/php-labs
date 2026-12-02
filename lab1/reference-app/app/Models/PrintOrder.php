<?php

namespace App\Models;

use App\Enums\TopicEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintOrder extends Model
{
    public const STATUSES = [
        'new' => 'Нова',
        'in_work' => 'В роботі',
        'done' => 'Виконана',
        'cancelled' => 'Скасована',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'topic',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'topic' => TopicEnum::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}