@extends('layouts.guest')

@section('content')

    @php $title = $project->title . ' - Portfolio'; @endphp

    <article class="bg-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <header class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900">
                    {{ $project->title }}
                </h1>

                <div class="mt-4 flex items-center text-gray-500 text-sm">
                    <time datetime="{{ $project->created_at }}">
                        {{ $project->created_at->format('F d, Y') }}
                    </time>
                </div>
            </header>

            <!-- Featured Image -->
            @if($project->image)
                <div class="mb-8">
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full rounded-lg shadow-lg">
                </div>
            @endif

            <!-- Description -->
            <div class="prose prose-lg max-w-none">
                {!! nl2br(e($project->description)) !!}
            </div>

            <!-- Links -->
            @if($project->url || $project->github_url)
                <div class="mt-8 flex gap-6 text-lg">
                    @if($project->url)
                        <a href="{{ $project->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-500 font-medium">
                            Live Demo →
                        </a>
                    @endif
                    @if($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" class="text-gray-700 hover:text-gray-500 font-medium">
                            GitHub →
                        </a>
                    @endif
                </div>
            @endif

            <!-- Back Link -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <a href="{{ route('portfolio.index') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">
                    ← Back to Portfolio
                </a>
            </div>

        </div>
    </article>

@endsection
