<?php

namespace App\Domain\UseCase\Task;

use App\Domain\Dto\Policy\TaskIdDto;
use App\Domain\Entities\Factories\Task\DefaultTaskFactory;
use App\Domain\Entities\Task\AbstractTask;
use App\Domain\Entities\Task\TaskStatus;
use App\Domain\Exceptions\Task\TaskNotFoundException;
use App\Domain\Services\Auth\AuthorizeServiceInterface;

class TaskUseCase implements TaskUseCaseInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private AuthorizeServiceInterface $authorizeService,
    ) {}

    /**
     * @return AbstractTask[]
     */
    public function getAll(int $userId): array
    {
        return $this->taskRepository->findAll($userId);
    }

    public function create(int $userId, string $title, ?string $description, ?TaskStatus $taskStatus): AbstractTask
    {
        $task = DefaultTaskFactory::create($title, $description, $taskStatus, $userId);

        return $this->taskRepository->save($task);
    }

    /**
     * @throws TaskNotFoundException
     */
    public function get(int $id): AbstractTask
    {
        $this->authorizeService->authorizeTaskMember(new TaskIdDto($id));
        $task = $this->taskRepository->findById($id);

        if ($task === null) {
            throw new TaskNotFoundException("Task with ID $id not found");
        }

        return $task;
    }

    /**
     * @throws TaskNotFoundException
     */
    public function update(int $id, string $title, ?string $description, ?TaskStatus $taskStatus): AbstractTask
    {
        $this->authorizeService->authorizeTaskMember(new TaskIdDto($id));
        $task = $this->get($id);

        $task->setTitle($title);
        $task->setDescription($description);
        if ($taskStatus !== null) {
            $task->setStatus($taskStatus);
        }

        $this->taskRepository->update($task);

        return $task;
    }

    /**
     * @throws TaskNotFoundException
     */
    public function delete(int $id): AbstractTask
    {
        $this->authorizeService->authorizeTaskMember(new TaskIdDto($id));
        $task = $this->get($id);

        $this->taskRepository->delete($id);

        return $task;
    }
}
