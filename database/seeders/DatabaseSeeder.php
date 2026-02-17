<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Tag;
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

        $tags = Tag::factory()->count(10)->create();

        $articles = Article::factory()->count(20)->create();

        $tags_id = $tags->pluck('id');

        $articles->each(callback: function ($article) use ($tags_id) {
           $article->tags()->attach($tags_id->random(3));
           \App\Models\Comment::factory(3)->create([
              'article_id' => $article->id
           ]);

           \App\Models\State::factory(1)->create([
               'article_id' => $article->id
           ]);
        });

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
