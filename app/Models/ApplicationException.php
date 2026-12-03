<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationException extends Model
{
    protected $table = 'application_exceptions';

    protected $fillable = [
        'exception_class',
        'message',
        'file',
        'line',
        'route',
        'url',
        'method',
        'user_id',
        'context',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'occurred_at' => 'datetime',
        ];
    }
}