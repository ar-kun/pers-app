<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\RequiresDevelopmentEnvironment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    use RequiresDevelopmentEnvironment;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->requireDevelopmentEnvironment();

        $members = [
            ['name' => 'Agung Saputra', 'position_id' => 1, 'department_id' => 1],
            ['name' => 'AI SULIS TIKA URMA', 'position_id' => 2, 'department_id' => 1],
            ['name' => 'Aprilia Kaerunisa', 'position_id' => 3, 'department_id' => 1],
            ['name' => 'Arinal Haqy Janiarti', 'position_id' => 4, 'department_id' => 1],
            ['name' => 'Dinda Adista putri', 'position_id' => 3, 'department_id' => 1],
            ['name' => 'FAHRIZA FAZRI PUTRA SATRIA', 'position_id' => 4, 'department_id' => 1],
            ['name' => 'Hawarizmi Ummul Adzkia', 'position_id' => 5, 'department_id' => 2],
            ['name' => 'Ladyna Shanda', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'Lulum Saibah', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'M. huzayfahtun najmi', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'Muhammad Fajar Taufik', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'Muhammad Fauzan Alfarizi', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'MUTHIA RAUDHATUL AULIA', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'Najlaa Fariliyah', 'position_id' => 6, 'department_id' => 2],
            ['name' => 'NISA AULIA ZAHRA', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'RAFI AKMAL PERMANA', 'position_id' => 5, 'department_id' => 3],
            ['name' => 'RAHMA AULIA', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'Resita Alya Gita Wulandari', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'Reva Tunazla', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'Reva Tunazla', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'SHANDHIKA DWI PUTRA', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'Abdhina Kurnia Billah', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'AWAMIRILLAH QORNAINI', 'position_id' => 5, 'department_id' => 4],
            ['name' => 'Dapit Saepudin', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'DIANA ANIS FARDAH', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'Fadli Akbar Deliansyah', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'KGS. MOCH ALFARIZI', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'M Adzkar Ramdhan S', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'Muhamad gilang el-fatta', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'Muhammad Fiksar', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'MUHAMMAD MIRZA RIDHODHINILLAH', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'Nasrullah-Media', 'position_id' => 5, 'department_id' => 5],
            ['name' => 'Nofa Noviani', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'Nurrifani Herdiyanti', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'RAFALNA ASTIA PUTRI RACHMAN', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'Riana Meilani', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'Salwa Maulidina', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'SHELA SETIAPUTRI', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'SITI HILYAH LESTARI', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'Suci Rahmadani', 'position_id' => 6, 'department_id' => 5],
            ['name' => 'Tsani Septiyani', 'position_id' => 6, 'department_id' => 4],
            ['name' => 'Zidan Prawira firman', 'position_id' => 6, 'department_id' => 3],
            ['name' => 'Zulva Fadillah', 'position_id' => 6, 'department_id' => 2],
        ];

        $membersData = [];
        foreach ($members as $member) {
            $membersData[] = [
                'name' => $member['name'],
                'photo' => null,
                'email' => 'upm.member@example.com',
                'phone' => '02112345678',
                'date_of_birth' => now(),
                'bio' => 'Ini adalah bio dalam bahasa Indonesian untuk UPM UMMI. UPM UMMI adalah Unit Pers Mahasiswa Universitas Muhammadiyah Magelang yang bergerak di bidang jurnalistik dan media kampus. Kami berkomitmen untuk menyajikan informasi yang akurat, terpercaya, dan bermanfaat bagi komunitas kampus serta masyarakat luas. Melalui berbagai platform media, kami berusaha menjadi sumber berita dan informasi yang inspiratif serta edukatif.',
                'bio_en' => 'This is the bio in English for UPM UMMI. UPM UMMI is the Student Press Unit of Muhammadiyah University of Magelang that operates in the field of journalism and campus media. We are committed to providing accurate, reliable, and beneficial information for the campus community and the wider society. Through various media platforms, we strive to be a source of news and information that is inspiring and educational.',
                'social_instagram' => 'https://www.instagram.com/upm.ummi/',
                'social_twitter' => 'https://www.instagram.com/upm.ummi/',
                'social_linkedin' => 'https://www.instagram.com/upm.ummi/',
                'position_id' => $member['position_id'],
                'department_id' => $member['department_id'],
                'is_active' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('members')->insert($membersData);
    }
}
