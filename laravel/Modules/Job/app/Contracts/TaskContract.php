<?php

declare(strict_types=1);

namespace Modules\Job\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Job\Models\Task;

/**
 * @phpstan-require-extends Model
 */
interface TaskContract
{
    /**
     * Returns Eloquent Builder.
     *
     * @return Builder<Task>
     */
    public function builder(): Builder;

    /**
     * Returns a task by its primary key.
     */
    public function find(Task|int $id): Task;

    /**
     * Returns all tasks.
     *
     * @return EloquentCollection<int, Task>
     */
    public function findAll(): EloquentCollection;

    /**
     * Returns all active tasks.
     *
     * @return EloquentCollection<int, Task>
     */
    public function findAllActive(): EloquentCollection;

    /**
     * Creates a new task with the given data.
     *
     * @param  array<string, mixed>  $input
     */
    public function store(array $input): Task|bool;

    /**
     * Updates the given task with the given data.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(array $input, Task $task): Task;

    /**
     * Deletes the given task.
     */
    public function destroy(Task|int $id): bool;

    /**
     * Executes the given task.
     */
    public function execute(Task|int $id): Task;
}
