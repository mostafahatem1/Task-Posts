<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         if (request()->is('api/show/post/*')) {
            return [
                'title' => $this->title,
                'slug' => $this->slug,
                'desc' => $this->desc,
                'status' => $this->status(),
                'created_at' => $this->created_at->format('Y-m-d H:i:s'),
                'post_url' => route('frontend.post.show', $this->slug),
                'user' => UserResource::make($this->user),
                'category' => CategoryResource::make($this->category),
            ];
        } else  {
            return [
                'title' => $this->title,
                'slug' => $this->slug,
                'status' => $this->status(),
                'created_at' => $this->created_at->format('Y-m-d H:i:s'),
                'user' => UserResource::make($this->user),
                'media' => ImageResource::collection($this->images),

            ];
        }
    }
}
