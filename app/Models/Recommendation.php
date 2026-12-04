<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    protected $fillable = [
        'report_id',
        'created_by',
        'problem',
        'possible_causes',
        'recommendation',
        'actions',
        'priority',
        'validation',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'possible_causes' => 'array',
            'actions' => 'array',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
