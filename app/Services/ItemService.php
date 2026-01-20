<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Facades\Storage;

class ItemService
{
  public function createItem(array $data, $image = null)
  {
    // cek apakah ada file gambar yang diupload
    if($image) {
      // simpan file gambarnya
      $path = $image->store('images', 'public');
      $data['image_path'] = $path; // simpan path gambar ke data
    }

    $item = Item::create($data);

    return $item;
  }

  public function updateItem(Item $item, array $data, $image = null)
  {
    // cek apakah ada file gambar yang lama
    if($image) {
      if($item->image_path) {
        // hapus gambar lama
        Storage::disk('public')->delete($item->image_path);
      }
      // simpan file gambar yang baru
      $path = $image->store('images', 'public');
      $data['image_path'] = $path; // simpan path gambar ke data
    }

    $item->update($data);

    return $item;
  }
}

