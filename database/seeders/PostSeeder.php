<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Status;
use App\Models\Type;
use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

        $samplePosts = [
            [
                'title_id' => 'Panduan Lengkap Pengembangan Web Modern',
                'title_en' => 'Complete Guide to Modern Web Development',
                'content_id' => 'Dalam era digital saat ini, pengembangan web telah mengalami evolusi yang sangat pesat. Teknologi-teknologi baru bermunculan dan mengubah cara kita membangun aplikasi web. Artikel ini akan membahas secara mendalam tentang tren dan teknologi terbaru dalam pengembangan web modern.',
                'content_en' => 'In today\'s digital era, web development has undergone rapid evolution. New technologies are emerging and changing the way we build web applications. This article will discuss in depth the latest trends and technologies in modern web development.',
                'image' => 'posts/web-development.jpg',
            ],
            [
                'title_id' => 'Strategi Digital Marketing untuk UMKM',
                'title_en' => 'Digital Marketing Strategies for SMEs',
                'content_id' => 'Usaha Mikro, Kecil, dan Menengah (UMKM) memiliki peran penting dalam perekonomian Indonesia. Dengan memanfaatkan strategi digital marketing yang tepat, UMKM dapat mengembangkan bisnis mereka dengan lebih efektif dan menjangkau pasar yang lebih luas.',
                'content_en' => 'Micro, Small, and Medium Enterprises (SMEs) play an important role in the Indonesian economy. By utilizing the right digital marketing strategies, SMEs can develop their businesses more effectively and reach a wider market.',
                'image' => 'posts/digital-marketing.jpg',
            ],
            [
                'title_id' => 'Tips Produktivitas untuk Remote Worker',
                'title_en' => 'Productivity Tips for Remote Workers',
                'content_id' => 'Bekerja dari rumah telah menjadi normal baru bagi banyak profesional. Namun, bekerja secara remote memiliki tantangan tersendiri dalam menjaga produktivitas. Berikut adalah tips-tips praktis untuk meningkatkan produktivitas saat bekerja dari rumah.',
                'content_en' => 'Working from home has become the new normal for many professionals. However, working remotely has its own challenges in maintaining productivity. Here are practical tips to increase productivity when working from home.',
                'image' => 'posts/remote-work.jpg',
            ],
            [
                'title_id' => 'Mengenal Machine Learning dan AI',
                'title_en' => 'Understanding Machine Learning and AI',
                'content_id' => 'Artificial Intelligence (AI) dan Machine Learning (ML) telah mengubah berbagai aspek kehidupan kita. Dari rekomendasi produk di e-commerce hingga asisten virtual di smartphone, teknologi ini hadir di mana-mana. Mari kita pelajari dasar-dasar AI dan ML.',
                'content_en' => 'Artificial Intelligence (AI) and Machine Learning (ML) have changed various aspects of our lives. From product recommendations in e-commerce to virtual assistants on smartphones, this technology is everywhere. Let\'s learn the basics of AI and ML.',
                'image' => 'posts/ai-ml.jpg',
            ],
            [
                'title_id' => 'Pentingnya Cybersecurity di Era Digital',
                'title_en' => 'The Importance of Cybersecurity in the Digital Era',
                'content_id' => 'Dengan semakin digitalisasi berbagai aspek kehidupan, keamanan siber menjadi semakin penting. Ancaman cyber attacks terus meningkat dan semakin sophisticated. Artikel ini membahas mengapa cybersecurity sangat penting dan bagaimana melindungi diri dari ancaman cyber.',
                'content_en' => 'With the increasing digitalization of various aspects of life, cybersecurity is becoming increasingly important. Cyber attack threats continue to increase and become more sophisticated. This article discusses why cybersecurity is so important and how to protect yourself from cyber threats.',
                'image' => 'posts/cybersecurity.jpg',
            ],
            [
                'title_id' => 'Trend Desain UI/UX 2024',
                'title_en' => 'UI/UX Design Trends 2024',
                'content_id' => 'Dunia desain UI/UX terus berkembang dengan tren-tren baru yang muncul setiap tahunnya. Tahun 2024 membawa berbagai inovasi dalam desain antarmuka dan pengalaman pengguna. Mari kita eksplorasi tren-tren desain yang akan mendominasi tahun ini.',
                'content_en' => 'The world of UI/UX design continues to evolve with new trends emerging every year. 2024 brings various innovations in interface design and user experience. Let\'s explore the design trends that will dominate this year.',
                'image' => 'posts/ui-ux-trends.jpg',
            ],
            [
                'title_id' => 'Mengoptimalkan SEO untuk Meningkatkan Visibilitas Online',
                'title_en' => 'Optimizing SEO to Increase Online Visibility',
                'content_id' => 'Search Engine Optimization (SEO) adalah kunci untuk meningkatkan visibilitas website Anda di mesin pencari. Dengan strategi SEO yang tepat, Anda dapat menarik lebih banyak pengunjung dan meningkatkan peringkat situs Anda di hasil pencarian.',
                'content_en' => 'Search Engine Optimization (SEO) is the key to increasing your website\'s visibility on search engines. With the right SEO strategies, you can attract more visitors and improve your site\'s ranking in search results.',
                'image' => 'posts/seo-optimization.jpg',
            ],
            [
                'title_id' => 'Peran Media Sosial dalam Pemasaran Digital',
                'title_en' => 'The Role of Social Media in Digital Marketing',
                'content_id' => 'Media sosial telah menjadi platform penting dalam strategi pemasaran digital. Dengan jutaan pengguna aktif setiap hari, media sosial menawarkan peluang besar untuk menjangkau audiens yang lebih luas dan membangun hubungan dengan pelanggan.',
                'content_en' => 'Social media has become an important platform in digital marketing strategies. With millions of active users every day, social media offers great opportunities to reach a wider audience and build relationships with customers.',
                'image' => 'posts/social-media-marketing.jpg',
            ],
            [
                'title_id' => 'Inovasi Teknologi dalam Industri E-Commerce',
                'title_en' => 'Technological Innovations in the E-Commerce Industry',
                'content_id' => 'Industri e-commerce terus berkembang dengan inovasi teknologi terbaru. Dari penggunaan AI hingga augmented reality, teknologi-teknologi ini mengubah cara konsumen berbelanja online dan meningkatkan pengalaman pengguna.',
                'content_en' => 'The e-commerce industry continues to evolve with the latest technological innovations. From the use of AI to augmented reality, these technologies are changing the way consumers shop online and enhancing user experience.',
                'image' => 'posts/ecommerce-innovation.jpg',
            ],
            [
                'title_id' => 'Strategi Konten untuk Meningkatkan Engagement Audiens',
                'title_en' => 'Content Strategies to Increase Audience Engagement',
                'content_id' => 'Konten yang relevan dan menarik adalah kunci untuk meningkatkan engagement audiens. Dengan strategi konten yang tepat, Anda dapat membangun komunitas yang setia dan meningkatkan interaksi dengan merek Anda.',
                'content_en' => 'Relevant and engaging content is key to increasing audience engagement. With the right content strategies, you can build a loyal community and enhance interaction with your brand.',
                'image' => 'posts/content-strategy.jpg',
            ],
            [
                'title_id' => 'Analisis Data untuk Pengambilan Keputusan Bisnis',
                'title_en' => 'Data Analysis for Business Decision Making',
                'content_id' => 'Analisis data memainkan peran penting dalam pengambilan keputusan bisnis. Dengan memahami data yang ada, perusahaan dapat mengidentifikasi tren, mengukur kinerja, dan membuat strategi yang lebih efektif.',
                'content_en' => 'Data analysis plays a crucial role in business decision making. By understanding existing data, companies can identify trends, measure performance, and create more effective strategies.',
                'image' => 'posts/data-analysis.jpg',
            ],
            [
                'title_id' => 'Transformasi Digital di Era Modern',
                'title_en' => 'Digital Transformation in the Modern Era',
                'content_id' => 'Transformasi digital telah menjadi kebutuhan bagi bisnis di era modern ini. Dengan mengadopsi teknologi digital, perusahaan dapat meningkatkan efisiensi operasional, memperluas jangkauan pasar, dan menciptakan nilai tambah bagi pelanggan.',
                'content_en' => 'Digital transformation has become a necessity for businesses in this modern era. By adopting digital technologies, companies can enhance operational efficiency, expand market reach, and create added value for customers.',
                'image' => 'posts/digital-transformation.jpg',
            ],
            [
                'title_id' => 'Masa Depan Teknologi 5G',
                'title_en' => 'The Future of 5G Technology',
                'content_id' => 'Teknologi 5G menjanjikan kecepatan internet yang lebih tinggi dan konektivitas yang lebih baik. Dengan adopsi 5G yang semakin meluas, berbagai sektor seperti kesehatan, transportasi, dan hiburan akan mengalami perubahan signifikan.',
                'content_en' => '5G technology promises higher internet speeds and better connectivity. With the increasing adoption of 5G, various sectors such as healthcare, transportation, and entertainment will experience significant changes.',
                'image' => 'posts/5g-technology.jpg',
            ],
            [
                'title_id' => 'Etika dalam Pengembangan Teknologi',
                'title_en' => 'Ethics in Technology Development',
                'content_id' => 'Dalam pengembangan teknologi, etika memainkan peran penting untuk memastikan bahwa inovasi yang dihasilkan tidak merugikan masyarakat. Artikel ini membahas berbagai aspek etika yang perlu dipertimbangkan dalam proses pengembangan teknologi.',
                'content_en' => 'In technology development, ethics plays an important role in ensuring that the innovations produced do not harm society. This article discusses various ethical aspects that need to be considered in the technology development process.',
                'image' => 'posts/technology-ethics.jpg',
            ],
        ];

        $categories = Category::all();
        $types = Type::all();
        $status = Status::where('id', Status::PUBLISHED)->first();
        $faker = Faker::create();

        foreach ($samplePosts as $index => $postData) {
            $post = Post::create([
                'slug' => Str::slug($postData['title_en']).'-'.time().'-'.$index,
                'published_at' => now()->subMonths(1)->addDays(rand(0, 30)),
                'image' => $postData['image'],
                'category_id' => $categories->random()->id,
                'type_id' => $types->random()->id,
                'status_id' => $status->id,
                'created_by' => 1,
            ]);

            // Create Indonesian translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => Language::ID, // is Indonesian
                'title' => $postData['title_id'],
                'content' => $postData['content_id']."\n\n".$faker->paragraphs(5, true),
                'created_by' => 1,
            ]);

            // Create English translation
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => Language::EN, // is English
                'title' => $postData['title_en'],
                'content' => $postData['content_en']."\n\n".$faker->paragraphs(5, true),
                'created_by' => 1,
            ]);
        }
    }
}
