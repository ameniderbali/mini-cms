<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

it('lists only published posts with the resource shape', function () {
    $user = User::factory()->create(['name' => 'Alice Auteur']);
    $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    Post::factory()->for($user)->for($category)->published()->count(2)->create();
    Post::factory()->for($user)->for($category)->create([
        'title' => 'Brouillon cache',
        'slug' => 'brouillon-cache',
        'is_published' => false,
        'published_at' => null,
    ]);

    $response = $this->getJson('/api/posts');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 2)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'slug',
                    'excerpt',
                    'published_at',
                    'author',
                    'category',
                    'url',
                ],
            ],
            'links' => [
                'first',
                'last',
                'prev',
                'next',
            ],
            'meta' => [
                'current_page',
                'last_page',
                'per_page',
                'total',
            ],
        ]);
});

it('filters posts by category slug', function () {
    $user = User::factory()->create();
    $categoryA = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $categoryB = Category::factory()->create(['name' => 'PHP', 'slug' => 'php']);

    $postA = Post::factory()->for($user)->for($categoryA)->published()->create([
        'title' => 'Article Laravel',
        'slug' => 'article-laravel',
    ]);

    Post::factory()->for($user)->for($categoryB)->published()->create([
        'title' => 'Article PHP',
        'slug' => 'article-php',
    ]);

    $response = $this->getJson('/api/posts?category='.$categoryA->slug);

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', $postA->title)
        ->assertJsonPath('data.0.category.slug', $categoryA->slug);
});

it('returns 422 with a French message for an unknown category slug', function () {
    $response = $this->getJson('/api/posts?category=inexistante');

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors(['category'])
        ->assertJsonPath('errors.category.0', 'La valeur sélectionnée pour le champ catégorie est invalide.');
});

it('lists categories with published posts_count', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    Post::factory()->for($user)->for($category)->published()->count(2)->create();
    Post::factory()->for($user)->for($category)->create([
        'title' => 'Brouillon',
        'slug' => 'brouillon',
        'is_published' => false,
        'published_at' => null,
    ]);

    $response = $this->getJson('/api/categories');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'laravel')
        ->assertJsonPath('data.0.posts_count', 2);
});

it('returns a JSON 404 for an unknown category', function () {
    $response = $this->getJson('/api/categories/999');

    $response
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
