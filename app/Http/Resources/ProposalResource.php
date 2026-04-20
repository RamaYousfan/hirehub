<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProposalResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'project_id' => $this->project_id,

            'freelancer' => [
                'id' => $this->freelancer->id,
                'name' => $this->freelancer->name
            ],

            'proposed_amount' => $this->proposed_amount,
            'delivery_days' => $this->delivery_days,

            'cover_letter' => $this->cover_letter,

            'status' => $this->status,

            'attachments' => $this->attachments?->pluck('file_path')
        ];
    }
}