<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Create categories
        $categories = [
            'Technology',
            'Web Development',
            'Design',
            'Tutorial',
            'News',
        ];

        $categoryModels = [];
        foreach ($categories as $categoryName) {
            $categoryModels[] = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);
        }

        // Create tags
        $tags = [
            'Laravel',
            'PHP',
            'JavaScript',
            'Vue.js',
            'React',
            'TailwindCSS',
            'MySQL',
            'API',
            'Frontend',
            'Backend',
        ];

        $tagModels = [];
        foreach ($tags as $tagName) {
            $tagModels[] = Tag::create([
                'name' => $tagName,
                'slug' => Str::slug($tagName),
            ]);
        }

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 11',
                'excerpt' => 'Learn the basics of Laravel 11 and build your first web application.',
                'content' => "Laravel 11 brings exciting new features and improvements to the framework. In this tutorial, we'll explore the fundamentals and build a simple application.\n\nLaravel continues to be one of the most popular PHP frameworks, and version 11 introduces several enhancements that make development even more enjoyable.\n\nKey features include improved performance, better developer experience, and new tools for building modern web applications.",
                'category_id' => $categoryModels[1]->id,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Building RESTful APIs with Laravel',
                'excerpt' => 'A comprehensive guide to creating robust and scalable APIs using Laravel.',
                'content' => "APIs are the backbone of modern web applications. Laravel provides excellent tools for building RESTful APIs quickly and efficiently.\n\nIn this guide, we'll cover authentication, resource controllers, API resources, and best practices for API development.\n\nYou'll learn how to structure your API, handle errors gracefully, and implement proper versioning.",
                'category_id' => $categoryModels[3]->id,
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Modern Frontend Development with Vue.js',
                'excerpt' => 'Explore the power of Vue.js for building interactive user interfaces.',
                'content' => "Vue.js has become one of the most popular JavaScript frameworks for building user interfaces. Its simplicity and flexibility make it a great choice for projects of all sizes.\n\nWe'll explore Vue's reactive data system, component architecture, and how to integrate it with Laravel backends.\n\nBy the end of this tutorial, you'll be able to build dynamic, responsive web applications.",
                'category_id' => $categoryModels[1]->id,
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Database Design Best Practices',
                'excerpt' => 'Learn how to design efficient and scalable database schemas.',
                'content' => "Good database design is crucial for application performance and maintainability. In this article, we'll cover normalization, indexing, and relationships.\n\nWe'll also discuss common pitfalls and how to avoid them when designing your database schema.\n\nProper planning at the database level can save countless hours of refactoring later.",
                'category_id' => $categoryModels[3]->id,
                'is_published' => true,
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'TailwindCSS: Utility-First CSS Framework',
                'excerpt' => 'Discover how TailwindCSS can speed up your frontend development.',
                'content' => "TailwindCSS takes a different approach to styling with its utility-first methodology. Instead of writing custom CSS, you compose designs using utility classes.\n\nThis approach leads to faster development, smaller CSS files, and more maintainable code.\n\nWe'll explore the core concepts and build a responsive layout from scratch.",
                'category_id' => $categoryModels[2]->id,
                'is_published' => true,
                'published_at' => now()->subDays(25),
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create([
                'user_id' => $user->id,
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => $postData['excerpt'],
                'content' => $postData['content'],
                'category_id' => $postData['category_id'],
                'is_published' => $postData['is_published'],
                'published_at' => $postData['published_at'],
            ]);

            // Attach random tags to each post
            $post->tags()->attach(
                collect($tagModels)->random(rand(2, 4))->pluck('id')->toArray()
            );
        }

        // Create sample projects
        $projects = [
            [
                'title' => 'E-Commerce Platform',
                'description' => 'A full-featured e-commerce platform built with Laravel and Vue.js',
                'content' => "This project demonstrates a complete e-commerce solution with product management, shopping cart, payment integration, and order tracking.\n\nBuilt using Laravel for the backend API and Vue.js for the frontend, it showcases modern web development practices.\n\nFeatures include user authentication, product search, reviews, and an admin dashboard.",
                'url' => 'https://example.com/ecommerce',
                'github_url' => 'https://github.com/example/ecommerce',
                'is_published' => true,
            ],
            [
                'title' => 'Task Management System',
                'description' => 'A collaborative task management application for teams',
                'content' => "This task management system helps teams organize their work with boards, lists, and cards.\n\nInspired by popular tools like Trello, it includes drag-and-drop functionality, real-time updates, and team collaboration features.\n\nBuilt with Laravel, Livewire, and TailwindCSS for a seamless user experience.",
                'url' => 'https://example.com/tasks',
                'github_url' => 'https://github.com/example/tasks',
                'is_published' => true,
            ],
            [
                'title' => 'Blog CMS',
                'description' => 'A content management system for bloggers and content creators',
                'content' => "A lightweight CMS designed specifically for bloggers. Features include markdown support, media management, and SEO optimization.\n\nThe admin panel is intuitive and easy to use, making content creation a breeze.\n\nBuilt with Laravel and includes features like scheduled posts, categories, and tags.",
                'url' => 'https://example.com/blog-cms',
                'github_url' => 'https://github.com/example/blog-cms',
                'is_published' => true,
            ],
            [
                'title' => 'Weather Dashboard',
                'description' => 'Real-time weather information and forecasts',
                'content' => "A beautiful weather dashboard that displays current conditions and forecasts using external weather APIs.\n\nFeatures include location search, favorite locations, and detailed weather metrics.\n\nBuilt with Vue.js and integrates with multiple weather data providers.",
                'url' => 'https://example.com/weather',
                'github_url' => 'https://github.com/example/weather',
                'is_published' => true,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::create([
                'title' => $projectData['title'],
                'slug' => Str::slug($projectData['title']),
                'description' => $projectData['description'],
                'content' => $projectData['content'],
                'url' => $projectData['url'],
                'github_url' => $projectData['github_url'],
                'is_published' => $projectData['is_published'],
            ]);
        }
    }
}
