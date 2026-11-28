<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name_en' => 'Lotus Bay',
                'name_km' => 'Lotus Bay',
                'slug' => 'lotus-bay',
                'type' => 'borey',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'status' => 'completed',
                'description_en' => "Our first gated community, where shaded streets, a central lotus pond and generous family homes set the standard for everything that followed. Completed in 2012, Lotus Bay remains one of the group's most loved addresses.",
                'description_km' => "សហគមន៍បិទបាំងដំបូងរបស់យើង ដែលផ្លូវមានម្លប់ ស្រះផ្កាឈូកនៅកណ្តាល និងផ្ទះគ្រួសារធំទូលាយ បានកំណត់ស្តង់ដារសម្រាប់គ្រប់គម្រោងបន្ទាប់។ បានបញ្ចប់ក្នុងឆ្នាំ២០១២ ហើយ Lotus Bay នៅតែជាអាសយដ្ឋានដែលគេស្រលាញ់បំផុតមួយរបស់ក្រុមហ៊ុន។",
                'gallery' => ['homes', 'project', 'csr'],
            ],
            [
                'name_en' => 'Verdant Park',
                'name_km' => 'Verdant Park',
                'slug' => 'verdant-park',
                'type' => 'borey',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'status' => 'completed',
                'description_en' => "A low-rise neighbourhood built around a ribbon of parkland, with walkable lanes, a community hall and homes that open onto green space. Verdant Park was designed for families who want the city close but the noise far away.",
                'description_km' => "សង្កាត់ទាបមួយដែលសាងសង់ជុំវិញផ្លូវសួនច្បារ មានផ្លូវដើរបាន សាលសហគមន៍ និងផ្ទះដែលបើកទៅកាន់កន្លែងបៃតង។ Verdant Park ត្រូវបានរចនាសម្រាប់គ្រួសារដែលចង់ឱ្យទីក្រុងនៅជិត ប៉ុន្តែសំឡេងរំខាននៅឆ្ងាយ។",
                'gallery' => ['project', 'homes', 'news'],
            ],
            [
                'name_en' => 'Sunrise Terrace',
                'name_km' => 'Sunrise Terrace',
                'slug' => 'sunrise-terrace',
                'type' => 'borey',
                'location_en' => 'Siem Reap',
                'location_km' => 'សៀមរាប',
                'status' => 'under_construction',
                'description_en' => "A new community on the edge of Siem Reap, arranged around a shaded central boulevard and a series of small courtyards. The first phase is under construction, with handover planned for late 2027.",
                'description_km' => "សហគមន៍ថ្មីនៅគែមក្រុងសៀមរាប ដែលរៀបចំជុំវិញមហាវិថីកណ្តាលមានម្លប់ និងទីធ្លាតូចៗជាច្រើន។ ដំណាក់កាលដំបូងកំពុងសាងសង់ ដោយគ្រោងប្រគល់ជូននៅចុងឆ្នាំ២០២៧។",
                'gallery' => ['construction', 'project', 'homes'],
            ],
            [
                'name_en' => 'Verde One Tower',
                'name_km' => 'Verde One Tower',
                'slug' => 'verde-one-tower',
                'type' => 'commercial',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'status' => 'under_construction',
                'description_en' => "A twelve-storey office and retail tower on a busy corner, with a shaded podium, flexible floor plates and a rooftop terrace. Verde One is being built by Verde Construction for Verde Investment.",
                'description_km' => "ប៉មការិយាល័យ និងលក់រាយដប់ពីរជាន់នៅជ្រុងដែលមានចរាចរណ៍ច្រើន ជាមួយផ្នែកក្រោមមានម្លប់ ជាន់ដែលអាចប្តូរបាន និងដំបូលមានទីធ្លាបើកចំហ។ Verde One កំពុងសាងសង់ដោយ Verde Construction សម្រាប់ Verde Investment។",
                'gallery' => ['investment', 'construction', 'project'],
            ],
            [
                'name_en' => 'Mekong Grove',
                'name_km' => 'Mekong Grove',
                'slug' => 'mekong-grove',
                'type' => 'borey',
                'location_en' => 'Kampong Cham',
                'location_km' => 'កំពង់ចាម',
                'status' => 'planned',
                'description_en' => "A planned riverside community in Kampong Cham, with terraced homes stepping down toward the water and a protected green corridor along the bank. Design work is underway, with construction expected to begin in 2027.",
                'description_km' => "សហគមន៍តាមដងទន្លេដែលគ្រោងទុកនៅកំពង់ចាម មានផ្ទះជាន់រៀបខ្ពស់ទាបឆ្ពោះទៅទឹក និងខ្សែបៃតងដែលត្រូវបានការពារនៅតាមច្រាំង។ ការងាររចនាកំពុងដំណើរការ ហើយការសាងសង់ត្រូវបានគ្រោងទុកចាប់ផ្តើមក្នុងឆ្នាំ២០២៧។",
                'gallery' => ['project', 'csr', 'homes'],
            ],
            [
                'name_en' => 'Palm Court Retail',
                'name_km' => 'Palm Court Retail',
                'slug' => 'palm-court-retail',
                'type' => 'commercial',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'status' => 'completed',
                'description_en' => "A neighbourhood retail centre with a shaded courtyard, a mix of local and international tenants and a small events space. Palm Court is managed by Verde Investment and sits at the heart of the Lotus Bay community.",
                'description_km' => "មជ្ឈមណ្ឌលលក់រាយក្នុងសង្កាត់ ដែលមានទីធ្លាមានម្លប់ អ្នកជួលមូលដ្ឋាន និងអន្តរជាតិ និងកន្លែងព្រឹត្តិការណ៍តូចមួយ។ Palm Court គ្រប់គ្រងដោយ Verde Investment និងស្ថិតនៅកណ្តាលសហគមន៍ Lotus Bay។",
                'gallery' => ['investment', 'news', 'project'],
            ],
            [
                'name_en' => 'Riverside Condo',
                'name_km' => 'Riverside Condo',
                'slug' => 'riverside-condo',
                'type' => 'condo',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'status' => 'completed',
                'description_en' => "A compact condominium block with generous balconies, a shared roof garden and a short walk to the riverfront. Riverside Condo was completed in 2024 and is fully occupied.",
                'description_km' => "អគារខុនដូតូចមួយដែលមានយ៉រវាំងធំទូលាយ សួនច្បារលើដំបូលរួម និងដើរលេងទៅមាតទន្លេបានឆាប់រហ័ស។ Riverside Condo បានបញ្ចប់ក្នុងឆ្នាំ២០២៤ និងមានអ្នករស់នៅពេញហើយ។",
                'gallery' => ['homes', 'project', 'investment'],
            ],
            [
                'name_en' => 'The Terrace',
                'name_km' => 'The Terrace',
                'slug' => 'the-terrace',
                'type' => 'condo',
                'location_en' => 'Sihanoukville',
                'location_km' => 'ព្រះសីហនុ',
                'status' => 'planned',
                'description_en' => "A small coastal condominium planned for Sihanoukville, with shaded terraces, a shared pool and a design that keeps the sea breeze moving through the building. Launch is planned for 2027.",
                'description_km' => "ខុនដូថ្មីតាមឆ្នេរសមុទ្រដែលគ្រោងទុកសម្រាប់ក្រុងព្រះសីហនុ មានដំបូលរៀបមានម្លប់ អាងហែលទឹករួម និងការរចនាដែលរក្សាខ្យល់សមុទ្រឱ្យហូរឆ្លងកាត់អគារ។ ការដាក់ដំណើរការត្រូវបានគ្រោងទុកក្នុងឆ្នាំ២០២៧។",
                'gallery' => ['project', 'homes', 'csr'],
            ],
        ];

        $images = [
            'lotus-bay' => 'images/project-lotus-bay.jpg',
            'verdant-park' => 'images/project-verdant-park.jpg',
            'sunrise-terrace' => 'images/project-sunrise-terrace.jpg',
            'verde-one-tower' => 'images/project-verde-one-tower.jpg',
            'mekong-grove' => 'images/project-mekong-grove.jpg',
            'palm-court-retail' => 'images/project-palm-court.jpg',
            'riverside-condo' => 'images/project-riverside-condo.jpg',
            'the-terrace' => 'images/project-the-terrace.jpg',
        ];

        $galleries = [
            'lotus-bay' => ['images/project-lotus-bay.jpg', 'images/gallery-1.jpg', 'images/gallery-2.jpg'],
            'verdant-park' => ['images/project-verdant-park.jpg', 'images/gallery-2.jpg', 'images/gallery-3.jpg'],
            'sunrise-terrace' => ['images/project-sunrise-terrace.jpg', 'images/gallery-3.jpg', 'images/gallery-1.jpg'],
            'verde-one-tower' => ['images/project-verde-one-tower.jpg', 'images/gallery-3.jpg', 'images/gallery-2.jpg'],
            'mekong-grove' => ['images/project-mekong-grove.jpg', 'images/gallery-2.jpg', 'images/gallery-1.jpg'],
            'palm-court-retail' => ['images/project-palm-court.jpg', 'images/gallery-1.jpg', 'images/gallery-3.jpg'],
            'riverside-condo' => ['images/project-riverside-condo.jpg', 'images/gallery-3.jpg', 'images/gallery-2.jpg'],
            'the-terrace' => ['images/project-the-terrace.jpg', 'images/gallery-1.jpg', 'images/gallery-2.jpg'],
        ];

        foreach ($projects as $project) {
            $slug = $project['slug'];
            $project['image'] = $images[$slug] ?? null;
            $project['gallery'] = $galleries[$slug] ?? $project['gallery'];

            Project::updateOrCreate(['slug' => $slug], $project);
        }
    }
}