<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('admin123'),
        ]);
        $admin->assignRole('admin');

        // Editor user  
        $editor = User::firstOrCreate([
            'email' => 'editor@example.com'
        ], [
            'name' => 'Editor User',
            'password' => Hash::make('editor123'),
        ]);
        $editor->assignRole('editor');

        // Regular user
        $user = User::firstOrCreate([
            'email' => 'user@example.com'
        ], [
            'name' => 'Regular User',
            'password' => Hash::make('user123'),
        ]);
        $user->assignRole('user');
    }
}