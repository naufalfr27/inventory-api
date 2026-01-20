<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('items')->truncate();

        $items = [
            [
                'name' => 'Laptop Dell Inspiron 15',
                'description' => 'Laptop Dell Inspiron 15 dengan prosesor Intel i5, RAM 8GB, dan SSD 256GB.',
                'image_path' => null,
                'total_stock' => 10,
                'available_stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Proyektor Epson X123',
                'description' => 'Proyektor Epson X123 dengan resolusi Full HD dan konektivitas HDMI.',
                'image_path' => null,
                'total_stock' => 10,
                'available_stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kamera Canon EOS 200D',
                'description' => 'Kamera DSLR Canon EOS 200D dengan lensa kit 18-55mm.',
                'image_path' => null,
                'total_stock' => 10,
                'available_stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // kalo pake Query Builder jangan lupa tambahkan created_at dan updated_at secara manual
        DB::table('items')->insert($items);

        Schema::enableForeignKeyConstraints();
    }
}
