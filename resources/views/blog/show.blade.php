@extends('layouts.guest')

@section('content')

    @php $title = $post->title . ' - Blog'; @endphp

    <article class="bg-white py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <header class="mb-8">
                @if($post->category)
                    <span class="text-sm font-semibold text-indigo-600 uppercase tracking-wide">
                        {{ $post->category->name }}
                    </span>
                @endif

                <h1 class="mt-2 text-4xl font-bold text-gray-900">
                    {{ $post->title }}
                </h1>

                <div class="mt-4 flex items-center text-gray-500">
                    <span>By {{ $post->user->name }}</span>
                    <span class="mx-2">•</span>
                    <time datetime="{{ $post->published_at }}">{{ $post->published_at->format('F d, Y') }}</time>
                </div>

                @if($post->tags->count() > 0)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                            <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </header>

            <!-- Featured Image -->
            @if($post->featured_image)
                <div class="mb-8">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-lg">
                </div>
            @endif

            <!-- Content -->
            <div class="prose prose-lg max-w-none">
                {!! nl2br(e($post->content)) !!}
            </div>

            <!-- Back Link -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <a href="{{ route('blog.index') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">
                    ← Back to Blog
                </a>
            </div>

        </div>
    </article>

@endsection