<?php

namespace App\Repositories;

use App\Models\Project;

class ProjectRepository
{

    public function all()
    {
        return Project::with('tasks','user')
            ->latest()
            ->get();
    }

    public function overdueProjects()
    {
        return Project::where('deadline','<',now())
            ->where('progress','<',100)
            ->get();
    }

    public function dashboardProjects()
    {
        return Project::latest()
            ->take(5)
            ->get();
    }

}