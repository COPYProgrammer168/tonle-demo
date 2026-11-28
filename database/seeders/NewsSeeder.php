<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title_en' => 'Chroy Changvar community clean-up day',
                'title_km' => 'ថ្ងៃសម្អាតសហគមន៍ជ្រោយចង្វារ',
                'slug' => 'chroy-changvar-community-clean-up',
                'category_en' => 'Community',
                'category_km' => 'សហគមន៍',
                'body_en' => "More than two hundred volunteers joined our first neighbourhood clean-up of the year along Street 60 in Chroy Changvar.\n\nVerde Cares provided gloves, tools and refreshments, and the local commune supplied trucks for the collected waste. We will run a second day in the autumn.",
                'body_km' => "អ្នកស្ម័គ្រចិត្តជាងពីររយនាក់បានចូលរួមក្នុងការសម្អាតសង្កាត់ដំបូងរបស់យើងក្នុងឆ្នាំនេះ តាមបណ្តោយផ្លូវលេខ ៦០ ក្នុងជ្រោយចង្វារ។\n\nVerde Cares បានផ្តល់ស្រោមដៃ ឧបករណ៍ និងភេសជ្ជៈ ហើយអាជ្ញាធរមូលដ្ឋានបានផ្តល់ឡានសម្រាប់ដឹកសំរាមដែលប្រមូលបាន។ យើងនឹងរៀបចំថ្ងៃទីពីរក្នុងរដូវស្លឹកឈើជ្រុះ។",
                'image' => 'csr',
                'published_at' => '2026-10-05 08:00:00',
            ],
            [
                'title_en' => 'Riverside Condo launches to strong interest',
                'title_km' => 'Riverside Condo ដាក់ដំណើរការដោយមានចំណាប់អារម្មណ៍ខ្លាំង',
                'slug' => 'riverside-condo-launch',
                'category_en' => 'Projects',
                'category_km' => 'គម្រោង',
                'body_en' => "Riverside Condo has launched with a mix of one- and two-bedroom homes, a shared roof garden and a short walk to the riverfront.\n\nThe first release sold out within three weeks. A small number of resale units are now available through Verde Investment.",
                'body_km' => "Riverside Condo បានដាក់ដំណើរការជាមួយផ្ទះមួយ និងពីរបន្ទប់គេង សួនច្បារលើដំបូលរួម និងដើរលេងទៅមាតទន្លេបានឆាប់រហ័ស។\n\nការលក់ដំបូងបានអស់ក្នុងរយៈពេលបីសប្តាហ៍។ ឥឡូវនេះមានឯកតាលក់ឡើងវិញមួយចំនួនតាមរយៈ Verde Investment។",
                'image' => 'homes',
                'published_at' => '2026-09-28 14:00:00',
            ],
            [
                'title_en' => 'Sunrise Terrace tops out in Siem Reap',
                'title_km' => 'Sunrise Terrace ឈានដល់កម្ពស់ខ្ពស់បំផុតនៅសៀមរាប',
                'slug' => 'sunrise-terrace-tops-out',
                'category_en' => 'Projects',
                'category_km' => 'គម្រោង',
                'body_en' => "The final concrete pour at Sunrise Terrace was completed this week, marking the highest point of the first phase.\n\nOur site team and Verde Construction marked the moment with the workers and families who have been part of the build. Handover is planned for late 2027.",
                'body_km' => "ការចាក់បេតុងចុងក្រោយនៅ Sunrise Terrace ត្រូវបានបញ្ចប់ក្នុងសប្តាហ៍នេះ ដែលសម្គាល់កម្ពស់ខ្ពស់បំផុតនៃដំណាក់កាលដំបូង។\n\nក្រុមការងារគេហទំព័រ និង Verde Construction បានអបអរពេលនោះជាមួយកម្មករ និងគ្រួសារដែលបានចូលរួមក្នុងការសាងសង់។ ការប្រគល់ជូនត្រូវបានគ្រោងទុកនៅចុងឆ្នាំ២០២៧។",
                'image' => 'construction',
                'published_at' => '2026-09-18 09:00:00',
            ],
            [
                'title_en' => 'Skills for Tomorrow holds scholarship day',
                'title_km' => 'Skills for Tomorrow រៀបចំថ្ងៃអាហារូបករណ៍',
                'slug' => 'skills-for-tomorrow-scholarship-day',
                'category_en' => 'CSR',
                'category_km' => 'ទំនួយខុសត្រូវសង្គម',
                'body_en' => "Forty young people received paid apprenticeships and safety training at our scholarship day in Phnom Penh.\n\nThe programme pairs classroom learning with on-site mentoring in carpentry, plumbing and landscaping, with full-time roles offered where positions are available.",
                'body_km' => "យុវជនចំនួន ៤០ នាក់ បានទទួលការបណ្តុះបណ្តាលដោយបើកប្រាក់ខែ និងការបណ្តុះបណ្តាលសុវត្ថិភាពនៅថ្ងៃអាហារូបករណ៍របស់យើងនៅភ្នំពេញ។\n\nកម្មវិធីនេះភ្ជាប់ការរៀនក្នុងថ្នាក់ជាមួយការណែនាំនៅគេហទំព័រសាងសង់ក្នុងវិស័យឈើ ប្រព័ន្ធទឹក និងការតុបតែងផ្ទះ ដោយមានមុខតំណែងពេញម៉ោងប្រសិនបើមានឱកាស។",
                'image' => 'careers',
                'published_at' => '2026-08-12 08:15:00',
            ],
            [
                'title_en' => 'Verde Construction marks 8 years',
                'title_km' => 'Verde Construction អបអរលើ ៨ ឆ្នាំ',
                'slug' => 'verde-construction-eight-years',
                'category_en' => 'Group',
                'category_km' => 'ក្រុមហ៊ុន',
                'body_en' => "Verde Construction has completed eight years as the group's in-house builder, delivering residential, hospitality and commercial projects across Cambodia.\n\nThe team is now working on three active sites while continuing to take on third-party commissions.",
                'body_km' => "Verde Construction បានបញ្ចប់ប្រាំបីឆ្នាំក្នុងនាមជាអ្នកសាងសង់ផ្ទាល់ខ្លួនរបស់ក្រុមហ៊ុន ដោយបានបញ្ចប់គម្រោងលំនៅដ្ឋាន សណាគារ និងពាណិជ្ជកម្មនៅទូទាំងកម្ពុជា។\n\nក្រុមការងារកំពុងធ្វើការលើគេហទំព័រសកម្មបី ខណៈដែលនៅតែទទួលគម្រោងពីភាគីទីបី។",
                'image' => 'investment',
                'published_at' => '2026-07-02 10:30:00',
            ],
            [
                'title_en' => 'Group blood drive brings staff together',
                'title_km' => 'ការបរិច្ចាគឈាមរបស់ក្រុមហ៊ុន ប្រមូលផ្តុំបុគ្គលិក',
                'slug' => 'group-blood-drive',
                'category_en' => 'Community',
                'category_km' => 'សហគមន៍',
                'body_en' => "Staff from all three Verde companies donated blood at a group-wide drive hosted with the national blood service.\n\nWe collected more than ninety units and plan to make the drive an annual event across our Phnom Penh and Siem Reap offices.",
                'body_km' => "បុគ្គលិកពីក្រុមហ៊ុន Verde ទាំងបីបានបរិច្ចាគឈាមក្នុងការប្រមូលឈាមរបស់ក្រុមហ៊ុន ដែលរៀបចំជាមួយសេវាឈាមជាតិ។\n\nយើងបានប្រមូលឈាមលើសពី ៩០ ឯកតា ហើយគ្រោងរៀបចំជាព្រឹត្តិការណ៍ប្រចាំឆ្នាំនៅគេហទំព័រភ្នំពេញ និងសៀមរាបរបស់យើង។",
                'image' => 'news',
                'published_at' => '2026-06-10 11:00:00',
            ],
        ];

        $images = [
            'chroy-changvar-community-clean-up' => 'images/news-1.jpg',
            'riverside-condo-launch' => 'images/news-2.jpg',
            'sunrise-terrace-tops-out' => 'images/news-3.jpg',
            'skills-for-tomorrow-scholarship-day' => 'images/news-4.jpg',
            'verde-construction-eight-years' => 'images/news-5.jpg',
            'group-blood-drive' => 'images/news-6.jpg',
        ];

        foreach ($posts as $post) {
            $post['image'] = $images[$post['slug']] ?? $post['image'];

            News::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}