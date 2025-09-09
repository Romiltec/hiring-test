<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserExam extends Model
{
    protected $table = 'user_exam';

    protected $fillable = [
        'user_id',
        'exam_id',
        'vote',
    ];

    protected function casts(): array
    {
        return [
            'vote' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
