<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Membuat "Wrapper" (Pembungkus) data supaya output JSON-nya cantik, rapi, dan URL fotonya lengkap
        // Logic: Ubah image_path yang tadinya cuma images/mobil.jpg menjadi URL lengkap 
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image_url' => $this->image_path ? Storage::url($this->image_path) : null,
            'total_stock' => $this->total_stock,
            'available_stock' => $this->available_stock,
        ];
    }
}
