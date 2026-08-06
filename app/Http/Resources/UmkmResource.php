<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UmkmResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'business_name' => $this->business_name,
            'slug' => $this->slug,
            'owner_name' => $this->owner_name,
            'whatsapp_number' => $this->whatsapp_number,
            'whatsapp_link' => 'https://wa.me/' . preg_replace('/[^0-9]/', '', $this->whatsapp_number),
            'address' => $this->address,
            'description' => $this->description,
            'banner_path' => $this->banner_path ? asset('storage/' . $this->banner_path) : null,
            'is_verified' => (bool) $this->is_verified,
            'category' => [
                'id' => $this->category->id ?? null,
                'name' => $this->category->name ?? null,
                'slug' => $this->category->slug ?? null,
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
