<?php

namespace App\Http\Controllers\Api;

use App\Domain\Entities\Task\TaskStatus;
use App\Domain\UseCase\Task\TaskUseCaseInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\Task\TaskCollection;
use App\Http\Resources\Task\TaskResource;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskUseCaseInterface $taskUseCase,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = $this->taskUseCase->getAll(Auth::id());
        return new TaskCollection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $task = $this->taskUseCase->create(
            Auth::id(),
            $data['title'],
            $data['description'],
            $data['status'] ? TaskStatus::from($data['status']) : null,
        );
        return new TaskResource($task);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = $this->taskUseCase->get($id);
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, string $id)
    {
        $data = $request->validated();
        $task = $this->taskUseCase->update(
            $id,
            $data['title'],
            $data['description'],
            $data['status'] ? TaskStatus::from($data['status']) : null,
        );
        return new TaskResource($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = $this->taskUseCase->delete($id);
        return new TaskResource($task);
    }
}
