<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'actor_name',
        'action',
        'subject_type',
        'subject_id',
        'subject_name',
        'url',
        'created_at',
    ];

    protected $casts = ['created_at' => 'datetime'];

    public static function record(string $action, string $subjectType, ?int $subjectId, string $subjectName, ?string $url = null): void
    {
        $actor = auth()->user();
        if (!$actor) {
            return;
        }

        static::create([
            'actor_id' => $actor->id,
            'actor_name' => $actor->first_name ?: $actor->name,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'subject_name' => $subjectName,
            'url' => $url,
            'created_at' => now(),
        ]);
    }
}
