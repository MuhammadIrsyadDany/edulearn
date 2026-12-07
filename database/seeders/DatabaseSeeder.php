<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@edulearn.test'],
            [
                'name' => 'Hasna Nabila',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'student@edulearn.test'],
            [
                'name' => 'Muhammad Irsyad Dany',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
            ]
        );

        // Copy bundled sample video into private local storage
        $sampleSource = database_path('seeders/assets/sample-lesson.mp4');
        $sampleStoragePath = 'videos/sample-lesson.mp4';

        if (File::exists($sampleSource)) {
            Storage::disk('local')->put($sampleStoragePath, File::get($sampleSource));
        }

        $hasSample = Storage::disk('local')->exists($sampleStoragePath);
        $sampleSize = $hasSample ? Storage::disk('local')->size($sampleStoragePath) : null;

        if (Course::count() > 0) {
            return;
        }

        $course1 = Course::create([
            'title' => 'Learning how to create simple Swift applications',
            'description' => 'Pelajari dasar-dasar membangun aplikasi iOS modern dengan Swift, mulai dari layouting antarmuka, navigasi antar layar, hingga manajemen state yang rapi.',
            'instructor_name' => 'Hasna Nabila',
            'instructor_handle' => '@hasnanabila',
            'category' => 'Mobile Development',
            'cover_theme' => 'indigo',
            'status' => Course::STATUS_PUBLISHED,
            'created_by' => $admin->id,
        ]);

        $c1Lessons = [
            ['title' => '1. Pengenalan Xcode & Struktur Proyek', 'description' => 'Mengenal workspace Xcode, simulator, dan struktur folder proyek Swift.', 'sort_order' => 1, 'duration_minutes' => 15],
            ['title' => '2. Dasar Layout dengan SwiftUI Stacks', 'description' => 'Menggunakan VStack, HStack, dan ZStack untuk membangun tampilan responsif.', 'sort_order' => 2, 'duration_minutes' => 22],
            ['title' => '3. Navigasi & Passing Data Antar View', 'description' => 'Implementasi NavigationStack dan pengiriman data antar halaman.', 'sort_order' => 3, 'duration_minutes' => 25],
            ['title' => '4. State Management & Preview', 'description' => 'Mengelola @State dan @Binding agar UI reaktif terhadap interaksi pengguna.', 'sort_order' => 4, 'duration_minutes' => 20],
        ];

        foreach ($c1Lessons as $index => $item) {
            $lesson = Lesson::create([
                'course_id' => $course1->id,
                'title' => $item['title'],
                'description' => $item['description'],
                'sort_order' => $item['sort_order'],
                'duration_minutes' => $item['duration_minutes'],
                'video_path' => $hasSample ? $sampleStoragePath : null,
                'video_original_name' => $hasSample ? 'sample-lesson.mp4' : null,
                'video_mime' => $hasSample ? 'video/mp4' : null,
                'video_size' => $sampleSize,
                'video_status' => $hasSample ? Lesson::VIDEO_READY : Lesson::VIDEO_PENDING,
            ]);

            if ($index === 0) {
                LessonProgress::create([
                    'user_id' => $student->id,
                    'lesson_id' => $lesson->id,
                    'completed_at' => now()->subDay(),
                ]);
            }
        }

        $course2 = Course::create([
            'title' => 'Mastering Laravel & Modern Web Architecture',
            'description' => 'Panduan praktis membangun aplikasi web terstruktur dengan Laravel: routing, middleware role-based access, Eloquent ORM, serta private video streaming.',
            'instructor_name' => 'Hasna Nabila',
            'instructor_handle' => '@hasnanabila',
            'category' => 'Web Development',
            'cover_theme' => 'coral',
            'status' => Course::STATUS_PUBLISHED,
            'created_by' => $admin->id,
        ]);

        $c2Lessons = [
            ['title' => '1. Arsitektur MVC & Routing Terstruktur', 'description' => 'Memahami pemisahan tanggung jawab antara Route, Controller, dan Blade View.', 'sort_order' => 1, 'duration_minutes' => 18, 'ready' => true],
            ['title' => '2. Autentikasi & Role-Based Middleware', 'description' => 'Membuat proteksi akses halaman Admin dan Student dengan middleware kustom.', 'sort_order' => 2, 'duration_minutes' => 24, 'ready' => true],
            ['title' => '3. Private Storage & Streaming Video HTTP Range', 'description' => 'Menyimpan file video secara privat dan menyajikan streaming aman dengan HTTP 206.', 'sort_order' => 3, 'duration_minutes' => 28, 'ready' => false],
        ];

        foreach ($c2Lessons as $item) {
            $ready = $item['ready'] && $hasSample;
            Lesson::create([
                'course_id' => $course2->id,
                'title' => $item['title'],
                'description' => $item['description'],
                'sort_order' => $item['sort_order'],
                'duration_minutes' => $item['duration_minutes'],
                'video_path' => $ready ? $sampleStoragePath : null,
                'video_original_name' => $ready ? 'sample-lesson.mp4' : null,
                'video_mime' => $ready ? 'video/mp4' : null,
                'video_size' => $ready ? $sampleSize : null,
                'video_status' => $ready ? Lesson::VIDEO_READY : Lesson::VIDEO_PENDING,
            ]);
        }

        $course3 = Course::create([
            'title' => 'UI/UX Design Systems with Tailwind CSS',
            'description' => 'Merancang komponen antarmuka yang konsisten, tipografi modern, serta tata letak responsif untuk aplikasi web edukasi.',
            'instructor_name' => 'Hasna Nabila',
            'instructor_handle' => '@hasnanabila',
            'category' => 'UI/UX Design',
            'cover_theme' => 'emerald',
            'status' => Course::STATUS_DRAFT,
            'created_by' => $admin->id,
        ]);

        Lesson::create([
            'course_id' => $course3->id,
            'title' => '1. Color Tokens & Typography Scale',
            'description' => 'Menentukan palet warna utama, aksen, dan hirarki tipografi.',
            'sort_order' => 1,
            'duration_minutes' => 16,
            'video_status' => Lesson::VIDEO_PENDING,
        ]);
    }
}
