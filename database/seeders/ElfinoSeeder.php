<?php

namespace Database\Seeders;

use App\Enums\BlogTheme;
use App\Models\Blog;
use App\Models\InstagramPost;
use App\Models\User;
use App\Models\YoutubeVideo;
use Illuminate\Database\Seeder;

class ElfinoSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Elfino Admin',
            'email' => 'admin@elfino.test',
        ]);

        Blog::query()->create([
            'title' => 'Sunday Cinnamon Buns & Sunday School',
            'slug' => 'sunday-cinnamon-buns-sunday-school',
            'theme' => BlogTheme::BidForABun,
            'excerpt' => 'How a simple baking tradition became a sweet way to gather friends after church.',
            'content' => "Every Sunday after service, I set out a tray of warm cinnamon buns on the kitchen counter. The smell fills the whole house — buttery, sugary, and somehow full of grace.\n\nWhat started as a treat for my little cousins turned into a weekly \"Bid for a Bun\" moment: friends place gentle bids, and the winner takes home the last golden roll. All proceeds go to our church youth fund.\n\nIt is silly, it is girly, and it is deeply good. Faith and flour can live in the same kitchen.",
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_published' => true,
            'published_at' => now()->subDays(3),
        ]);

        Blog::query()->create([
            'title' => 'When the Storm Stilled My Heart',
            'slug' => 'when-the-storm-stilled-my-heart',
            'theme' => BlogTheme::MiraclesOfJesus,
            'excerpt' => 'A reflection on Jesus calming the sea — and calming my anxious thoughts.',
            'content' => "I used to read the story of Jesus calming the storm like a bedtime tale. Then life handed me a season of fear I could not outrun.\n\nOne night, kneeling by my window while rain hammered the glass, I whispered the same words the disciples cried: \"Lord, do You not care?\" And slowly — not instantly, but truly — peace arrived.\n\nJesus still speaks to the wind. He still speaks to us.",
            'is_published' => true,
            'published_at' => now()->subDays(7),
        ]);

        Blog::query()->create([
            'title' => 'Grace Like Morning Light',
            'slug' => 'grace-like-morning-light',
            'theme' => BlogTheme::Sermons,
            'excerpt' => 'A short sermon on waking up to mercy every single day.',
            'content' => "Beloved, grace is not a reward for the perfect morning quiet time. Grace is the light that finds you anyway — in messy hair, unanswered prayers, and half-finished to-do lists.\n\nGod's mercies are new every morning. Not because we earned them. Because He loves us.\n\nLet that truth dress you today: you are held, you are chosen, you are enough in Christ.",
            'is_published' => true,
            'published_at' => now()->subDays(1),
        ]);

        YoutubeVideo::query()->create([
            'title' => 'Worship Morning Vlog',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'A gentle Sunday routine — devotion, outfit, and church bells.',
            'sort_order' => 1,
        ]);

        YoutubeVideo::query()->create([
            'title' => 'Miracles Study Session',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'Walking through the Gospel miracles with tea and highlighters.',
            'sort_order' => 2,
        ]);

        YoutubeVideo::query()->create([
            'title' => 'Bid for a Bun — Live Bake',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'Come bake soft brioche buns with me after evening prayer.',
            'sort_order' => 3,
        ]);

        InstagramPost::query()->create([
            'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&h=600&fit=crop',
            'post_url' => 'https://instagram.com',
            'caption' => 'Pink skies & quiet prayers ✨',
            'sort_order' => 1,
        ]);

        InstagramPost::query()->create([
            'image_url' => 'https://images.unsplash.com/photo-1438232998711-995b7058bbb3?w=600&h=600&fit=crop',
            'post_url' => 'https://instagram.com',
            'caption' => 'Church flowers & grateful heart',
            'sort_order' => 2,
        ]);

        InstagramPost::query()->create([
            'image_url' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=600&h=600&fit=crop',
            'post_url' => 'https://instagram.com',
            'caption' => 'Fresh buns, fresh mercies 🌸',
            'sort_order' => 3,
        ]);
    }
}
