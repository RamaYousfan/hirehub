<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,
            'description' => $this->description,

            'budget' => $this->budget_type === 'hourly'
                ? $this->budget . '/hr'
                : $this->budget,

            'status' => $this->status,

            'deadline' => $this->deadline,

            'client' => [
                'id' => $this->client->id,
                'name' => $this->client->name
            ],

            'tags' => $this->tags?->pluck('name'),

            'proposals_count' => $this->proposals_count ?? $this->proposals->count(),

            'attachments' => $this->attachments?->pluck('file_path'),

            'reviews' => $this->reviews?->map(fn($r) => [
                'rating' => $r->rating,
                'comment' => $r->comment
            ])
        ];
    }
}