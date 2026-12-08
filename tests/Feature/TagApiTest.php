<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

it('lists tags with posts count', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    $publishedPost = Post::factory()->for($user)->for($category)->published()->create();
    $publishedPost->tags()->attach($tag);

    $draftPost = Post::factory()->for($user)->for($category)->create();
    $draftPost->tags()->attach($tag);

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'slug', 'posts_count'],
            ],
        ]);
});

it('filters posts by tag slug', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $tag = Tag::factory()->create(['name' => 'PHP', 'slug' => 'php']);
    $otherTag = Tag::factory()->create(['name' => 'Vue', 'slug' => 'vue']);

    $postWithTag = Post::factory()->for($user)->for($category)->published()->create();
    $postWithTag->tags()->attach($tag);

    $postWithoutTag = Post::factory()->for($user)->for($category)->published()->create();
    $postWithoutTag->tags()->attach($otherTag);

    $this->getJson('/api/posts?tag=php')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $postWithTag->id);
});

it('returns 404 for an unknown tag', function () {
    $this->getJson('/api/tags/999999')->assertNotFound();
});
