<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'page' => 'about',
                'section' => 'hero',
                'title_en' => 'Twenty years of building with care.',
                'title_km' => 'អស់រយៈពេលម្ភៃឆ្នាំនៃការសាងសង់ដោយយកចិត្តទុកដាក់។',
                'subtitle_en' => 'Founded in Phnom Penh in 2006, Tonle Verde Group has grown into a family of three specialist companies united by a simple belief: good places are built slowly, honestly and together.',
                'subtitle_km' => 'បង្កើតឡើងនៅភ្នំពេញក្នុងឆ្នាំ២០០៦ Tonle Verde Group បានក្លាយជាគ្រួសារក្រុមហ៊ុនជំនាញបី ដែលរួមគ្នាដោយជំនឿសាមញ្ញមួយ៖ កន្លែងល្អៗត្រូវបានសាងសង់យឺតៗ ដោយស្មោះត្រង់ និងរួមគ្នា។',
                'image' => 'images/page-about.jpg',
            ],
            [
                'page' => 'about',
                'section' => 'story',
                'title_en' => 'Rooted in Cambodia',
                'title_km' => 'មានឫសគល់នៅកម្ពុជា',
                'subtitle_en' => 'We began with a single residential plot on the edge of the city. Two decades later we have developed roughly a thousand hectares, delivered many communities, and built the in-house construction and investment arms that let us see a project through from first sketch to final key.',
                'subtitle_km' => 'យើងចាប់ផ្តើមដោយដីលំនៅដ្ឋានតែមួយនៅគែមទីក្រុង។ ប៉ុន្មានទសវទ្ធីក្រោយ យើងបានអភិវឌ្ឍប្រហែលមួយពាន់ហិចតា បានបញ្ចប់សហគមន៍ជាច្រើន និងបានបង្កើតផ្នែកសំណង់ និងវិនិយោគផ្ទាល់ខ្លួន ដើម្បីមើលគម្រោងទាំងមូលចាប់ពីគំនូសដំបូងដល់កូនសោចុងក្រោយ។',
                'image' => 'images/about-story.jpg',
            ],
            [
                'page' => 'businesses',
                'section' => 'hero',
                'title_en' => 'Three companies, one standard.',
                'title_km' => 'ក្រុមហ៊ុនបី ស្តង់ដារតែមួយ។',
                'subtitle_en' => 'Each Verde subsidiary is a specialist in its field. Together they cover the full life of a place — planning it, building it and keeping it commercially alive.',
                'subtitle_km' => 'ក្រុមហ៊ុនសមាជិក Verde នីមួយៗជាអ្នកជំនាញក្នុងវិស័យរបស់ខ្លួន។ រួមគ្នាទៅ ពួកគេគ្របដណ្តប់ទិដ្ឋភាពទាំងមូលនៃកន្លែងមួយ — រៀបចំផែនការ សាងសង់ និងរក្សាឱ្យវានៅរស់រវើកពាណិជ្ជកម្ម។',
                'image' => 'images/page-businesses.jpg',
            ],
            [
                'page' => 'projects',
                'section' => 'hero',
                'title_en' => 'Places we have shaped.',
                'title_km' => 'កន្លែងដែលយើងបានបង្កើត។',
                'subtitle_en' => 'A selection of residential, commercial and mixed-use projects across Cambodia.',
                'subtitle_km' => 'គម្រោងលំនៅដ្ឋាន ពាណិជ្ជកម្ម និងប្រើប្រាស់ចម្រុះជ្រើសរើសមួយចំនួននៅទូទាំងកម្ពុជា។',
                'image' => 'images/page-projects.jpg',
            ],
            [
                'page' => 'csr',
                'section' => 'hero',
                'title_en' => 'Growing beyond our walls.',
                'title_km' => 'លូតលាស់ហួសពីជញ្ជាំងរបស់យើង។',
                'subtitle_en' => 'We measure success partly by what we give back. Our CSR work focuses on greener building, practical skills and stronger neighbourhoods.',
                'subtitle_km' => 'យើងវាស់ភាពជោគជ័យមួយផ្នែកដោយអ្វីដែលយើងផ្តល់ត្រឡប់ទៅវិញ។ ការងារ CSR របស់យើងផ្តោតលើការសាងសង់បៃតង ជំនាញជាក់ស្តែង និងសង្កាត់ដែលរឹងមាំជាងមុន។',
                'image' => 'images/page-csr.jpg',
            ],
            [
                'page' => 'news',
                'section' => 'hero',
                'title_en' => 'Latest from the group.',
                'title_km' => 'ព័ត៌មានចុងក្រោយពីក្រុមហ៊ុន។',
                'subtitle_en' => 'Announcements, project milestones and notes from across our companies.',
                'subtitle_km' => 'ការប្រកាស ដំណាក់កាលគម្រោង និងកំណត់ចំណាំពីក្រុមហ៊ុនរបស់យើង។',
                'image' => 'images/page-news.jpg',
            ],
            [
                'page' => 'careers',
                'section' => 'hero',
                'title_en' => 'Build your future with us.',
                'title_km' => 'សាងសង់អនាគតរបស់អ្នកជាមួយយើង។',
                'subtitle_en' => 'We are engineers, designers, project managers and people who care about places. If that sounds like you, we would like to meet you.',
                'subtitle_km' => 'យើងមានវិស្វករ អ្នករចនា អ្នកគ្រប់គ្រងគម្រោង និងមនុស្សដែលយកចិត្តទុកដាក់លើកន្លែងល្អៗ។ ប្រសិនបើនោះជាអ្នក យើងចង់ជួបអ្នក។',
                'image' => 'images/page-careers.jpg',
            ],
            [
                'page' => 'contact',
                'section' => 'hero',
                'title_en' => 'Start a conversation.',
                'title_km' => 'ចាប់ផ្តើមការសន្ទនា។',
                'subtitle_en' => 'Tell us what you are planning. We will point you to the right Verde company.',
                'subtitle_km' => 'ប្រាប់យើងអំពីអ្វីដែលអ្នកកំពុងគ្រោងទុក។ យើងនឹងណែនាំអ្នកទៅក្រុមហ៊ុន Verde ដែលត្រឹមត្រូវ។',
                'image' => 'images/page-contact.jpg',
            ],
            [
                'page' => 'privacy',
                'section' => 'hero',
                'title_en' => 'Privacy Policy',
                'title_km' => 'គោលការណ៍ភាពឯកជន',
                'subtitle_en' => 'This is a fictional portfolio demo. The site does not collect, store or sell personal data.',
                'subtitle_km' => 'នេះជាគម្រោងសាកល្បងប្រឌិតសម្រាប់ portfolio។ គេហទំព័រនេះមិនប្រមូល រក្សាទុក ឬលក់ទិន្នន័យផ្ទាល់ខ្លួនឡើយ។',
                'image' => 'images/page-privacy.jpg',
            ],
            [
                'page' => 'terms',
                'section' => 'hero',
                'title_en' => 'Terms & Conditions',
                'title_km' => 'លក្ខខណ្ឌប្រើប្រាស់',
                'subtitle_en' => 'Tonle Verde Group is a fictional company created for portfolio purposes.',
                'subtitle_km' => 'Tonle Verde Group គឺជាក្រុមហ៊ុនប្រឌិតដែលបង្កើតសម្រាប់គោលបំណង portfolio។',
                'image' => 'images/page-terms.jpg',
            ],
        ];

        foreach ($sections as $section) {
            PageSection::updateOrCreate(
                ['page' => $section['page'], 'section' => $section['section']],
                $section + ['is_active' => true, 'sort_order' => 0],
            );
        }
    }
}
