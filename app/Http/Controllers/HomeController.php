<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestProjects = Project::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('latestPosts', 'latestProjects'));
    }
}
