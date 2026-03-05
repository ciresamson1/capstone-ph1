<?php

namespace App\Http\Controllers;

use App\Models\Project;

class GanttController extends Controller
{

    public function index(Project $project)
    {

        $tasks = $project->tasks->map(function($task){

            return [

                'id'=>$task->id,
                'name'=>$task->title,
                'start'=>$task->created_at->format('Y-m-d'),
                'end'=>$task->due_date,
                'progress'=>$task->completed ? 100 : 0

            ];

        });

        return view('gantt.index',[
            'tasks'=>$tasks
        ]);

    }

}