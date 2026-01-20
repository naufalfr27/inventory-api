<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('users')->truncate();

        $users = [
            [
                'name' => 'staff',
                'email' => 'staff@kantor.com',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ],
            [
                'name' => 'admin',
                'email' => 'admin@kantor.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        ];

        // kalo pake eloquent tidak perlu tambahkan created_at dan updated_at secara manual
        foreach($users as $user){
            User::create($user);
        }

        Schema::enableForeignKeyConstraints();
    }
}
