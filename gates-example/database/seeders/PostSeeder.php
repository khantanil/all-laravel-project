<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run()
    {
        DB::table('posts')->insert([
            [
                'title' => 'Dolor animi iste praesentium possimus delectus vel...',
                'description' => 'Quia minus dolore tempora incidunt. Et esse tempora dolores.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Incidunt odio dignissimos eligendi quia.',
                'description' => 'Fugiat inventore dolores inventore eos ab sit quia.',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tempore molestiae dolorem placeat aperiam nisi ipsum.',
                'description' => 'Facere harum et labore id repudiandae laborum quidem.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Inventore laudantium repellat tempora assumenda adipisci.',
                'description' => 'Dolorum voluptas qui et harum neque quod odio. Eum modi.',
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Expedita excepturi dolor sit ut rerum saepe.',
                'description' => 'Magni explicabo ipsam quo. Explicabo et consequuntur sint.',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Beatae nulla qui placeat ea.',
                'description' => 'Sed dignissimos nulla laboriosam dolor ipsa vel expedita.',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Velit aliquid est rem quis consequatur ut laudantium.',
                'description' => 'Quod porro quis quo vero sit vel. Explicabo nemo iusto.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Corrupti velit deserunt iusto omnis.',
                'description' => 'Velit voluptatum sit unde laboriosam eos. Eius inventore.',
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Aut et excepturi voluptatibus et et consequatur voluptas.',
                'description' => 'Voluptatem nisi ad corrupti. Nam ex dolorum itaque.',
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Distinctio aut et rem eos dolorem voluptatibus.',
                'description' => 'Tempora id est est repellat deleniti et porro cumque.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
