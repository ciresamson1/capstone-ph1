<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(ProjectRepository $repo)
{
    $projects = $repo->all();

    return view('projects.index',compact('projects'));
}
}
