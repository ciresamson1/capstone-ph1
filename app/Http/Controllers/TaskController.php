<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function toggle(Task $task, TaskService $service)
{
    $service->toggle($task);

    return redirect()->back();
}
}
