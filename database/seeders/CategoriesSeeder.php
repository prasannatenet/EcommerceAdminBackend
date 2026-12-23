<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Necklace', 'slug' => 'necklace', 'parent_id' => null, 'description' => null, 'image' => 'categories/Zzbim2JJRTs9xNpQy2bcKPYSkiR8IqVfuMWFn1UD.jpg', 'position' => 0],
            ['name' => 'Bracelet', 'slug' => 'bracelet', 'parent_id' => null, 'description' => null, 'image' => 'categories/NBaaBO49w2iOnrVcMzHdqIyTGSW4EniduVDnPbha.webp', 'position' => 0],
            ['name' => 'Rings', 'slug' => 'rings', 'parent_id' => null, 'description' => null, 'image' => 'categories/gsNeAjlfhxbBe1AGnWb5LkIvwZqJ7wBAAnNPmvA5.jpg', 'position' => 0],
            ['name' => 'Earrings', 'slug' => 'earrings', 'parent_id' => null, 'description' => null, 'image' => 'categories/aJZ0WvdLolVvwJM3L72lKF8ryCigQbkZmi0rot1U.jpg', 'position' => 0],
            ['name' => 'Pendent', 'slug' => 'pendent', 'parent_id' => null, 'description' => null, 'image' => 'categories/jyTwTcI3ZTuyjoMGDJHEinZrmYkUCgvCYGUhxxZ6.jpg', 'position' => 0],
            ['name' => 'Studs', 'slug' => 'studs', 'parent_id' => null, 'description' => null, 'image' => 'categories/GrrHrqxgheAVkzJNsPQ23bJ2OhmDJVUYHxQwdf5w.jpg', 'position' => 0],
            ['name' => 'Bangles', 'slug' => 'bangles', 'parent_id' => null, 'description' => null, 'image' => 'categories/y5zUkoR6QUCyXIk4vlPv0gInEsS8fnGW15WgVSnj.jpg', 'position' => 0],
        ];

        $availableColumns = Schema::getColumnListing('categories');
        $uniqueColumn = in_array('slug', $availableColumns, true) ? 'slug' : 'name';

        foreach ($categories as $category) {
            $category = array_intersect_key($category, array_flip($availableColumns));

            DB::table('categories')->updateOrInsert(
                [$uniqueColumn => $category[$uniqueColumn]],
                $category,
            );
        }
    }
}
