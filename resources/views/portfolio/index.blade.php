@extends('layouts.guest')

@section('content')

    @php $title = 'Portfolio - ' . config('app.name'); @endphp

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <h1 class="text-4xl font-bold text-gray-900">Portfolio</h1>
            <p class="mt-2 text-gray-600 text-lg">
                Featured projects and latest work
            </p>
        </header>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

            @if($projects->count() > 0)
                @foreach($projects as $project)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <a href="{{ route('portfolio.show', $project->slug) }}">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-purple-500 to-pink-600"></div>
                            @endif
                        </a>

                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('portfolio.show', $project->slug) }}" class="hover:text-indigo-600">
                                    {{ $project->title }}
                                </a>
                            </h2>

                            <p class="mt-3 text-gray-600 line-clamp-3">
                                {{ $project->description }}
                            </p>

                            <div class="mt-4 flex gap-4 text-sm">
                                @if($project->url)
                                    <a href="{{ $project->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-500 font-medium">
                                        Live Demo →
                                    </a>
                                @endif
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="text-gray-600 hover:text-gray-500 font-medium">
                                        GitHub →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No projects found.</p>
                </div>
            @endif

        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $projects->links() }}
        </div>

    </div>

@endsection
