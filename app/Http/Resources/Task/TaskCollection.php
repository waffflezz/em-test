<?php

namespace App\Http\Resources\Task;

use Illuminate\Http\Resources\Json\ResourceCollection;

class TaskCollection extends ResourceCollection
{
    public static $wrap = null;

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int, mixed>
     */
    public function toArray($request): array
    {
        return $this->collection->transform(function ($task) use ($request) {
            return (new TaskResource($task))->toArray($request);
        })->all();
    }
}
