<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Notifications\TaskOverdueNotification;

class CheckOverdueTasks extends Command
{

    protected $signature = 'tasks:check-overdue';

    protected $description = 'Send notifications for overdue tasks';

    public function handle()
    {

        $tasks = Task::where('due_date','<',now())
            ->where('completed',false)
            ->get();

        foreach($tasks as $task){

            $task->project->user
                ->notify(new TaskOverdueNotification($task));

        }

    }

}