<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    $projects = Project::latest()->get();

    return view('admin', compact('projects'));
}
}
