<?php

use App\Models\Post;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

function apiPostData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Article envoye par l API',
        'slug' => 'article-envoye-par-l-api',
        'excerpt' => 'Resume envoye par API',
        'body' => 'Contenu complet de article envoye par API.',
        'is_published' => true,
    ], $overrides);
}

it('rejects unauthenticated post creation', function () {
    $response = $this->postJson('/api/posts', apiPostData());

    $response
        ->assertStatus(401)
        ->assertJsonPath('message', 'Unauthenticated.');

    $this->assertDatabaseCount('posts', 0);
});

it('creates a post for an authenticated author', function () {
    $author = User::factory()->create([
        'name' => 'Alice Auteur',
        'role' => 'author',
    ]);

    Sanctum::actingAs($author);

    $response = $this->postJson('/api/posts', apiPostData());

    $response
        ->assertStatus(201)
        ->assertJsonPath('data.slug', 'article-envoye-par-l-api')
        ->assertJsonPath('data.author', 'Alice Auteur');

    $this->assertDatabaseHas('posts', [
        'slug' => 'article-envoye-par-l-api',
        'user_id' => $author->id,
    ]);
});

it('returns validation errors for an invalid post', function () {
    $author = User::factory()->create(['role' => 'author']);

    Sanctum::actingAs($author);

    $response = $this->postJson('/api/posts', apiPostData([
        'title' => '',
    ]));

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title'])
        ->assertJsonPath('errors.title.0', 'Le champ titre est obligatoire.');
});

it('forbids updating another user post before validation', function () {
    $owner = User::factory()->create(['role' => 'author']);
    $otherAuthor = User::factory()->create(['role' => 'author']);

    $post = Post::factory()->for($owner)->create([
        'title' => 'Article original',
        'slug' => 'article-original',
    ]);

    Sanctum::actingAs($otherAuthor);

    $response = $this->putJson('/api/posts/'.$post->id, apiPostData([
        'title' => '',
        'slug' => 'article-original',
    ]));

    $response->assertStatus(403);
});

it('allows an author to delete their own post', function () {
    $author = User::factory()->create(['role' => 'author']);
    $post = Post::factory()->for($author)->create([
        'slug' => 'article-a-supprimer',
    ]);

    Sanctum::actingAs($author);

    $response = $this->deleteJson('/api/posts/'.$post->id);

    $response->assertNoContent();

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});

it('logs in and returns a usable token', function () {
    $user = User::factory()->create([
        'email' => 'alice@example.com',
        'password' => 'password',
    ]);

    $loginResponse = $this->postJson('/api/login', [
        'email' => 'alice@example.com',
        'password' => 'password',
    ]);

    $loginResponse
        ->assertStatus(201)
        ->assertJsonStructure([
            'token',
            'token_type',
        ]);

    $this->assertDatabaseCount('personal_access_tokens', 1);

    $token = $loginResponse->json('token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', 'alice@example.com');
});

it('rejects a wrong password with a neutral message', function () {
    $user = User::factory()->create([
        'email' => 'alice@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'alice@example.com',
        'password' => 'mauvais-mot-de-passe',
    ]);

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email'])
        ->assertJsonPath('errors.email.0', 'Ces identifiants ne correspondent à aucun compte.');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

it('revokes a real token on logout', function () {
    $user = User::factory()->create();

    $token = $user->createToken('api')->plainTextToken;

    $this->assertDatabaseCount('personal_access_tokens', 1);

    $response = $this->withToken($token)->postJson('/api/logout');

    $response->assertNoContent();

    $this->assertDatabaseCount('personal_access_tokens', 0);
});
