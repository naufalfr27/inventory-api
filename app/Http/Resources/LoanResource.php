<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoanResource extends JsonResource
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
            'user_id' => $this->user_id,
            'item_id' => $this->item_id,
            'tanggal_pinjam' => $this->borrow_date,
            'tanggal_kembali' => $this->return_date,
            'status' => $this->status,
            // menampilkan relasi item
            'item' => new ItemResource($this->whenLoaded('item')),
        ];
    }
}
