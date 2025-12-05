<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Category;
use App\Models\Type;
use App\Models\Status;
use App\Models\Language;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class PostTestDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Make sure we have required data
        $categories = Category::all();
        $types = Type::all();
        $status = Status::first();

        if ($categories->isEmpty() || $types->isEmpty() || !$status) {
            $this->command->info('Creating required categories, types, and status...');

            // Create some categories
            $categoryNames = [
                ['name' => 'Teknologi', 'name_en' => 'Technology'],
                ['name' => 'Bisnis', 'name_en' => 'Business'],
                ['name' => 'Lifestyle', 'name_en' => 'Lifestyle'],
                ['name' => 'Pendidikan', 'name_en' => 'Education'],
                ['name' => 'Kesehatan', 'name_en' => 'Health'],
            ];

            foreach ($categoryNames as $categoryData) {
                Category::firstOrCreate(
                    ['name' => $categoryData['name']],
                    $categoryData
                );
            }

            // Create some types
            $typeNames = [
                ['name' => 'Artikel', 'name_en' => 'Article'],
                ['name' => 'Tutorial', 'name_en' => 'Tutorial'],
                ['name' => 'Berita', 'name_en' => 'News'],
                ['name' => 'Review', 'name_en' => 'Review'],
            ];

            foreach ($typeNames as $typeData) {
                Type::firstOrCreate(
                    ['name' => $typeData['name']],
                    $typeData
                );
            }

            // Create status if not exists
            if (!Status::first()) {
                Status::create([
                    'name' => 'Published',
                    'name_en' => 'Published'
                ]);
            }

            $categories = Category::all();
            $types = Type::all();
            $status = Status::first();
        }

        // Create sample posts
        $samplePosts = [
            [
                'title_id' => 'Panduan Lengkap Pengembangan Web Modern',
                'title_en' => 'Complete Guide to Modern Web Development',
                'content_id' => 'Dalam era digital saat ini, pengembangan web telah mengalami evolusi yang sangat pesat. Teknologi-teknologi baru bermunculan dan mengubah cara kita membangun aplikasi web. Artikel ini akan membahas secara mendalam tentang tren dan teknologi terbaru dalam pengembangan web modern.',
                'content_en' => 'In today\'s digital era, web development has undergone rapid evolution. New technologies are emerging and changing the way we build web applications. This article will discuss in depth the latest trends and technologies in modern web development.',
                'image' => 'posts/web-development.jpg'
            ],
            [
                'title_id' => 'Strategi Digital Marketing untuk UMKM',
                'title_en' => 'Digital Marketing Strategies for SMEs',
                'content_id' => 'Usaha Mikro, Kecil, dan Menengah (UMKM) memiliki peran penting dalam perekonomian Indonesia. Dengan memanfaatkan strategi digital marketing yang tepat, UMKM dapat mengembangkan bisnis mereka dengan lebih efektif dan menjangkau pasar yang lebih luas.',
                'content_en' => 'Micro, Small, and Medium Enterprises (SMEs) play an important role in the Indonesian economy. By utilizing the right digital marketing strategies, SMEs can develop their businesses more effectively and reach a wider market.',
                'image' => 'posts/digital-marketing.jpg'
            ],
            [
                'title_id' => 'Tips Produktivitas untuk Remote Worker',
                'title_en' => 'Productivity Tips for Remote Workers',
                'content_id' => 'Bekerja dari rumah telah menjadi normal baru bagi banyak profesional. Namun, bekerja secara remote memiliki tantangan tersendiri dalam menjaga produktivitas. Berikut adalah tips-tips praktis untuk meningkatkan produktivitas saat bekerja dari rumah.',
                'content_en' => 'Working from home has become the new normal for many professionals. However, working remotely has its own challenges in maintaining productivity. Here are practical tips to increase productivity when working from home.',
                'image' => 'posts/remote-work.jpg'
            ],
            [
                'title_id' => 'Mengenal Machine Learning dan AI',
                'title_en' => 'Understanding Machine Learning and AI',
                'content_id' => 'Artificial Intelligence (AI) dan Machine Learning (ML) telah mengubah berbagai aspek kehidupan kita. Dari rekomendasi produk di e-commerce hingga asisten virtual di smartphone, teknologi ini hadir di mana-mana. Mari kita pelajari dasar-dasar AI dan ML.',
                'content_en' => 'Artificial Intelligence (AI) and Machine Learning (ML) have changed various aspects of our lives. From product recommendations in e-commerce to virtual assistants on smartphones, this technology is everywhere. Let\'s learn the basics of AI and ML.',
                'image' => 'posts/ai-ml.jpg'
            ],
            [
                'title_id' => 'Pentingnya Cybersecurity di Era Digital',
                'title_en' => 'The Importance of Cybersecurity in the Digital Era',
                'content_id' => 'Dengan semakin digitalisasi berbagai aspek kehidupan, keamanan siber menjadi semakin penting. Ancaman cyber attacks terus meningkat dan semakin sophisticated. Artikel ini membahas mengapa cybersecurity sangat penting dan bagaimana melindungi diri dari ancaman cyber.',
                'content_en' => 'With the increasing digitalization of various aspects of life, cybersecurity is becoming increasingly important. Cyber attack threats continue to increase and become more sophisticated. This article discusses why cybersecurity is so important and how to protect yourself from cyber threats.',
                'image' => 'posts/cybersecurity.jpg'
            ],
            [
                'title_id' => 'Trend Desain UI/UX 2024',
                'title_en' => 'UI/UX Design Trends 2024',
                'content_id' => 'Dunia desain UI/UX terus berkembang dengan tren-tren baru yang muncul setiap tahunnya. Tahun 2024 membawa berbagai inovasi dalam desain antarmuka dan pengalaman pengguna. Mari kita eksplorasi tren-tren desain yang akan mendominasi tahun ini.',
                'content_en' => 'The world of UI/UX design continues to evolve with new trends emerging every year. 2024 brings various innovations in interface design and user experience. Let\'s explore the design trends that will dominate this year.',
                'image' => 'posts/ui-ux-trends.jpg'
            ]
        ];

        foreach ($samplePosts as $index => $postData) {
            $post = Post::create([
                'slug' => Str::slug($postData['title_en']) . '-' . time() . '-' . $index,
                'published_at' => now()->subDays(rand(1, 30)),
                'image' => $postData['image'],
                'category_id' => $categories->random()->id,
                'type_id' => $types->random()->id,
                'status_id' => $status->id,
                'created_by' => 1,
            ]);

            // Create Indonesian translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => 1, // Assuming 1 is Indonesian
                'title' => $postData['title_id'],
                'content' => $postData['content_id'] . "\n\n" . $faker->paragraphs(5, true),
                'created_by' => 1,
            ]);

            // Create English translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => 2, // Assuming 2 is English
                'title' => $postData['title_en'],
                'content' => $postData['content_en'] . "\n\n" . $faker->paragraphs(5, true),
                'created_by' => 1,
            ]);
        }

        // Create additional random posts
        for ($i = 0; $i < 15; $i++) {
            $post = Post::create([
                'slug' => $faker->slug . '-' . time() . '-' . $i,
                'published_at' => now()->subDays(rand(1, 90)),
                'image' => 'posts/placeholder-' . ($i % 5 + 1) . '.jpg',
                'category_id' => $categories->random()->id,
                'type_id' => $types->random()->id,
                'status_id' => $status->id,
                'created_by' => 1,
            ]);

            // Indonesian translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => 1,
                'title' => $faker->sentence(6),
                'content' => $faker->paragraphs(8, true),
                'created_by' => 1,
            ]);

            // English translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => 2,
                'title' => $faker->sentence(6),
                'content' => $faker->paragraphs(8, true),
                'created_by' => 1,
            ]);
        }

        $this->command->info('Created ' . (count($samplePosts) + 15) . ' sample posts with translations.');
    }
}
