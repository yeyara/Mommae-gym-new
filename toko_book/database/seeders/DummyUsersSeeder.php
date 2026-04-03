<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
           [
              'name' => 'kaikai',
              'email' => 'admin@gmail.com',
              'role' => 'admin',
              'password' =>bcrypt('123456')
           ],
           [
              'name' => 'yara',
              'email' => 'kasir@gmail.com',
              'role' => 'kasir',
              'password' =>bcrypt('123456')
           ],
           [
              'name' => 'pak dzikri',
              'email' => 'owner@gmail.com',
              'role' => 'owner',
              'password' =>bcrypt('123456')
           ],
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
