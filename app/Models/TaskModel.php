<?php

namespace App\Models;

use App\Domain\Entities\Factories\Task\DefaultTaskFactory;
use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskModel extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'id');
    }

    public function toDomain(): AbstractTask
    {
        return DefaultTaskFactory::reconstitute(
            $this->id,
            $this->title,
            $this->description,
            $this->taskStatus,
            $this->user->id
        );
    }
}
