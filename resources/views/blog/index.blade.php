@extends('layouts.guest')

@section('content')

    @php $title = 'Blog - ' . config('app.name'); @endphp

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <header class="mb-12 text-center">
            <h1 class="text-4xl font-bold text-gray-900">Blog</h1>
            <p class="mt-2 text-gray-600 text-lg">
                Latest articles, guides and tutorials
            </p>
        </header>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600"></div>
                            @endif
                        </a>
                        <div class="p-6">
                            @if($post->category)
                                <span class="text-xs font-semibold text-indigo-600">
                                    {{ $post->category->name }}
                                </span>
                            @endif

                            <h2 class="mt-2 text-xl font-bold text-gray-900">
                                <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <p class="mt-3 text-gray-600 line-clamp-3">
                                {{ $post->excerpt }}
                            </p>

                            <div class="mt-4 text-sm text-gray-500">
                                <time datetime="{{ $post->published_at }}">
                                    {{ $post->published_at->format('M d, Y') }}
                                </time>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No blog posts found.</p>
                </div>
            @endif

        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $posts->links() }}
        </div>

    </div>

@endsection