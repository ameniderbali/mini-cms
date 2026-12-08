<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TagResource::collection(
            Tag::query()
                ->withCount(['posts' => fn (Builder $q) => $q->published()])
                ->orderBy('name')
                ->get()
        );
    }

    public function show(Tag $tag): TagResource
    {
        $tag->loadCount(['posts' => fn (Builder $q) => $q->published()]);

        return new TagResource($tag);
    }
}
