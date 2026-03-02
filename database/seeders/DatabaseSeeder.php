<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name'     => 'Rick',
            'email'    => 'rick@mail.com',
            'password' => Hash::make('rick'),
            'rol' => 'admin',
        ]);

        User::create([
            'name'     => 'Morty',
            'email'    => 'morty@mail.com',
            'password' => Hash::make('morty'),
            'rol' => 'vip',
        ]);

        User::create([
            'name'     => 'Summer',
            'email'    => 'summer@mail.com',
            'password' => Hash::make('summer'),
            'rol' => 'user',
        ]);

        DB::table('sales')->insert([
            [
                'product' => 'Figura de Goku Super Saiyan',
                'description' => 'Figura coleccionable de Goku en su transformación Super Saiyan.',
                'original_price' => 49.99,
                'final_price' => 39.99,
                'discount' => 20.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Naruto Modo Sabio',
                'description' => 'Figura detallada de Naruto Uzumaki en Modo Sabio.',
                'original_price' => 44.99,
                'final_price' => 34.99,
                'discount' => 22.22,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Luffy Gear 5',
                'description' => 'Figura de Monkey D. Luffy en su forma Gear 5.',
                'original_price' => 59.99,
                'final_price' => 49.99,
                'discount' => 16.67,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Levi Ackerman',
                'description' => 'Figura de Levi en pose de combate con su equipo de maniobras tridimensional.',
                'original_price' => 54.99,
                'final_price' => 42.99,
                'discount' => 21.83,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Tanjiro Kamado',
                'description' => 'Figura de Tanjiro con su katana en posición de ataque.',
                'original_price' => 39.99,
                'final_price' => 29.99,
                'discount' => 25.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Gojo Satoru',
                'description' => 'Figura de Gojo utilizando su técnica del Infinito.',
                'original_price' => 64.99,
                'final_price' => 52.99,
                'discount' => 18.46,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Mikasa Ackerman',
                'description' => 'Figura de Mikasa lista para la batalla.',
                'original_price' => 47.99,
                'final_price' => 36.99,
                'discount' => 22.92,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Ichigo Kurosaki',
                'description' => 'Figura de Ichigo en su forma de Shinigami con Zangetsu.',
                'original_price' => 45.99,
                'final_price' => 35.99,
                'discount' => 21.75,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Edward Elric',
                'description' => 'Figura de Edward realizando una transmutación alquímica.',
                'original_price' => 41.99,
                'final_price' => 31.99,
                'discount' => 23.82,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product' => 'Figura de Sailor Moon',
                'description' => 'Figura de Sailor Moon en pose clásica con su cetro lunar.',
                'original_price' => 37.99,
                'final_price' => 28.99,
                'discount' => 23.69,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
