@extends('layouts.guest')

@section('content')

    @php $title = 'Home - ' . config('app.name'); @endphp

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-extrabold sm:text-5xl md:text-6xl">
                    Welcome to My Portfolio
                </h1>
                <p class="mt-4 text-xl text-indigo-100">
                    Exploring ideas through code and creativity
                </p>
                <div class="mt-8 flex justify-center gap-4">
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-indigo-50">
                        Read Blog
                    </a>
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-500 bg-opacity-60 hover:bg-opacity-70">
                        View Projects
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Posts Section -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Latest Blog Posts</h2>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Recent thoughts and tutorials</p>
        </div>

        @if($latestPosts->count() > 0)
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($latestPosts as $post)
                    <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600"></div>
                        @endif
                        <div class="p-6">
                            @if($post->category)
                                <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $post->category->name }}</span>
                            @endif
                            <h3 class="mt-2 text-xl font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="mt-3 text-gray-600 dark:text-gray-400 line-clamp-3">{{ $post->excerpt }}</p>
                            <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-500">
                                <time datetime="{{ $post->published_at }}">{{ $post->published_at->format('M d, Y') }}</time>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('blog.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 font-medium">
                    View all posts →
                </a>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400">No posts yet. Check back soon!</p>
        @endif
    </div>

    <!-- Latest Projects Section -->
    <div class="bg-gray-100 dark:bg-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Featured Projects</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Recent work and experiments</p>
            </div>

            @if($latestProjects->count() > 0)
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($latestProjects as $project)
                        <article class="bg-white dark:bg-gray-900 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-purple-500 to-pink-600"></div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    <a href="{{ route('portfolio.show', $project->slug) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                        {{ $project->title }}
                                    </a>
                                </h3>
                                <p class="mt-3 text-gray-600 dark:text-gray-400 line-clamp-3">{{ $project->description }}</p>
                                <div class="mt-4 flex gap-4">
                                    @if($project->url)
                                        <a href="{{ $project->url }}" target="_blank" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-500">
                                            Live Demo →
                                        </a>
                                    @endif
                                    @if($project->github_url)
                                        <a href="{{ $project->github_url }}" target="_blank" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-500">
                                            GitHub →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8 text-center">
                    <a href="{{ route('portfolio.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 font-medium">
                        View all projects →
                    </a>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400">No projects yet. Check back soon!</p>
            @endif
        </div>
    </div>

@endsection