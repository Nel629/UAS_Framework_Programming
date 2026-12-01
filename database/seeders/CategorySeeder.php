<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Aksi', 'Petualangan', 'Komedi', 'Drama', 'Fantasi', 'Romantis', 'Slice of Life', 'Sci-Fi'];

        foreach ($names as $name) {
            // firstOrCreate: aman dijalankan berulang kali (tidak membuat duplikat)
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
