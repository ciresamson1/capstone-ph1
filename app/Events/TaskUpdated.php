<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Foundation\Events\Dispatchable;
use App\Events\TaskUpdated;

class TaskUpdated
{
    use Dispatchable;

    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function update(Request $request, Task $task)
    {
    $task->update($request->all());

    event(new TaskUpdated($task));

    return response()->json($task);
    }
}