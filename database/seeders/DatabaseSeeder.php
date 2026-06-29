<?php

namespace Database\Seeders;

use App\Models\Sticker;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            "nickname" => "testUser",
            "avatar" => "/avatars/3.png",
            "email" => "test@test",
            "password" => "test123",
            "role" => "user",
        ]);


        User::create([
            "nickname" => "admin",
            "avatar" => "/avatars/5.png",
            "email" => "admin@admin",
            "password" => "admin123",
            "role" => "admin",
        ]);

        Sticker::create([
            "title" => "Золотой ключик",
            "description" => "Откройте дверь в шахты",
            "file_path" => "/stickers/dweling.png"
        ]);
        Sticker::create([
            "title" => "Отличное начало",
            "description" => "Пройдите игру до Джунглей",
            "file_path" => "/stickers/jungle.png"
        ]);
        Sticker::create([
            "title" => "Улучшение навыков",
            "description" => "Одолеть Ольмека",
            "file_path" => "/stickers/olmec.png"
        ]);
        Sticker::create([
            "title" => "Пилигрим",
            "description" => "Дойти до подводного города",
            "file_path" => "/stickers/tidePool.png"
        ]);
        Sticker::create([
            "title" => "Настойчивый",
            "description" => "Дойти до ледянных",
            "file_path" => "/stickers/iceCaves.png"
        ]);
        Sticker::create([
            "title" => "Искатель приключений",
            "description" => "Дойти до храма",
            "file_path" => "/stickers/temple.png"
        ]);
        Sticker::create([
            "title" => "Повидавший многое",
            "description" => "Дойти до неовавилона",
            "file_path" => "/stickers/neobab.png"
        ]);
    }
}
