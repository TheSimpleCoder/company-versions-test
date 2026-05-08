<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'id' => $this->id,
                'name' => $this->name,
                'edrpou' => $this->edrpou,
                'address' => $this->address,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],

            'versions' => $this->versions
                ->sortBy('version')
                ->map(function ($version) {
                    return [
                        'version' => $version->version,
                        'data' => $version->new_data,
                        'created_at' => $version->created_at,
                    ];
                })
                ->values(),
        ];
    }
}
