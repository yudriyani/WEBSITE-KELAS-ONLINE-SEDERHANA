<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (dicantumkan di README)
        User::updateOrCreate(
            ['email' => 'admin@kelasonline.test'],
            ['name' => 'Admin', 'password' => 'password']
        );

        $categories = collect([
            'Web Development', 'Mobile Development', 'Data & AI', 'UI/UX Design',
        ])->map(fn ($name) => Category::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));

        $instructors = ['Budi Santoso', 'Siti Rahma', 'Andi Pratama'];

        for ($i = 1; $i <= 12; $i++) {
            $title = "Kelas Contoh {$i}";

            Course::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'category_id' => $categories[$i % 4]->id,
                    'title'       => $title,
                    'description' => "Deskripsi singkat untuk {$title}. Materi dasar sampai praktik.",
                    'instructor'  => $instructors[$i % 3],
                    'price'       => $i % 3 === 0 ? 0 : 150000 * ($i % 4 + 1),
                    'status'      => $i % 5 === 0 ? CourseStatus::Draft : CourseStatus::Published,
                ]
            );
        }
    }
}