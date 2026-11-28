<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title_en' => 'Software Development Intern',
                'title_km' => 'អ្នកបណ្តុះបណ្តាលអភិវឌ្ឍកម្មវិធី',
                'slug' => 'software-development-intern',
                'department' => 'it',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'type' => 'internship',
                'description_en' => "A six-month paid internship for a student or recent graduate who wants to build real software for a real-estate group. You will work alongside our small digital team on internal tools, the public website and data dashboards.",
                'description_km' => "ការបណ្តុះបណ្តាលបង់ប្រាក់ខែរយៈពេលប្រាំមួយខែ សម្រាប់និស្សិត ឬអ្នកសញ្ញាបត្រថ្មីៗ ដែលចង់បង្កើតកម្មវិធីពិតសម្រាប់ក្រុមហ៊ុនអចលនទ្រព្យ។ អ្នកនឹងធ្វើការជាមួយក្រុមឌីជីថាលតូចរបស់យើង លើឧបករណ៍ផ្ទាល់ខ្លួន គេហទំព័រសាធារណៈ និងផ្ទាំងទិន្នន័យ។",
                'responsibilities_en' => "Build and maintain internal web tools\nSupport the public website\nWrite tests and documentation\nJoin daily stand-ups and code reviews",
                'responsibilities_km' => "បង្កើត និងថែទាំឧបករណ៍គេហទំព័រផ្ទាល់ខ្លួន\nគាំទ្រគេហទំព័រសាធារណៈ\nសរសេរការសាកល្បង និងឯកសារ\nចូលរួមការប្រជុំប្រចាំថ្ងៃ និងការពិនិត្យកូដ",
                'requirements_en' => "Studying or recently graduated in computer science or a related field\nComfortable with HTML, CSS and JavaScript\nCurious and eager to learn\nA portfolio or GitHub link is a plus",
                'requirements_km' => "កំពុងសិក្សា ឬទើបបញ្ចប់វិទ្យាសាស្ត្រកុំព្យូទ័រ ឬវិស័យពាក់ព័ន្ធ\nមានភាពងាយស្រួលជាមួយ HTML, CSS និង JavaScript\nចូលចិត្តស្វែងយល់ និងរៀនសូត្រ\nមាន portfolio ឬតំណ GitHub ជាការបន្ថែម",
            ],
            [
                'title_en' => 'IT Support Officer',
                'title_km' => 'មន្ត្រីគាំទ្របច្ចេកវិទ្យាព័ត៌មាន',
                'slug' => 'it-support-officer',
                'department' => 'it',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'type' => 'full_time',
                'description_en' => "First-line support for around 120 staff across our head office and two active sites. You will keep laptops, networks and meeting rooms running, and log every issue so nothing is forgotten.",
                'description_km' => "ការគាំទ្រជួរមុខសម្រាប់បុគ្គលិកប្រហែល ១២០ នាក់ នៅការិយាល័យកណ្តាល និងគេហទំព័រសកម្មពីរ។ អ្នកនឹងថែទាំកុំព្យូទ័រ បណ្តាញ និងបន្ទប់ប្រជុំឱ្យដំណើរការ ហើយកត់ត្រារាល់បញ្ហា ដើម្បីកុំឱ្យភ្លេច។",
                'responsibilities_en' => "Respond to support tickets\nSet up and maintain devices\nSupport site offices\nMaintain IT inventory and backups",
                'responsibilities_km' => "ឆ្លើយតបសំបុត្រគាំទ្រ\nដំឡើង និងថែទាំឧបករណ៍\nគាំទ្រការិយាល័យគេហទំព័រ\nថែទាំបញ្ជីឧបករណ៍ និងការបម្រុងទុកទិន្នន័យ",
                'requirements_en' => "Diploma or degree in IT\n1-2 years of support experience\nPatient, clear communicator\nWilling to travel to sites",
                'requirements_km' => "បញ្ញាបត្រ ឬនិទ្ទេសវិទ្យាសាស្ត្រព័ត៌មានវិទ្យា\nបទពិសោធន៍គាំទ្រ ១-២ ឆ្នាំ\nអត់ធ្មត់ និងទំនាក់ទំនងច្បាស់លាស់\nព្រមធ្វើដំណើរទៅគេហទំព័រ",
            ],
            [
                'title_en' => 'Network Infrastructure Supervisor',
                'title_km' => 'អ្នកគ្រប់គ្រងហេដ្ឋារចនាសម្ព័ន្ធបណ្តាញ',
                'slug' => 'network-infrastructure-supervisor',
                'department' => 'it',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'type' => 'full_time',
                'description_en' => "Lead the network and infrastructure team across our offices and construction sites, with responsibility for uptime, security and the rollout of new site networks.",
                'description_km' => "ដឹកនាំក្រុមបណ្តាញ និងហេដ្ឋារចនាសម្ព័ន្ធនៅទូទាំងការិយាល័យ និងគេហទំព័រសាងសង់ ដោយទទួលខុសត្រូវលើភាពរស់រវើក សុវត្ថិភាព និងការដាក់ដំណើរការបណ្តាញគេហទំព័រថ្មីៗ។",
                'responsibilities_en' => "Supervise network technicians\nPlan and maintain LAN/WAN and Wi-Fi\nManage firewall and backup policies\nCoordinate site connectivity rollouts",
                'responsibilities_km' => "គ្រប់គ្រងអ្នកជំនាញបណ្តាញ\nរៀបចំ និងថែទាំ LAN/WAN និង Wi-Fi\nគ្រប់គ្រងគោលនយោបាយ firewall និងការបម្រុងទុក\nសម្របសម្រួលការដាក់ដំណើរការបណ្តាញគេហទំព័រ",
                'requirements_en' => "Degree in IT or networking\n3+ years of network experience\nCCNA or equivalent preferred\nStrong troubleshooting skills",
                'requirements_km' => "និទ្ទេសវិទ្យាសាស្ត្រព័ត៌មានវិទ្យា ឬបណ្តាញ\nបទពិសោធន៍បណ្តាញ ៣ ឆ្នាំឡើង\nCCNA ឬស្មើគ្នាជាការពេញចិត្ត\nជំនាញដោះស្រាយបញ្ហាខ្លាំង",
            ],
            [
                'title_en' => 'Project Engineer',
                'title_km' => 'វិស្វករគម្រោង',
                'slug' => 'project-engineer',
                'department' => 'engineering',
                'location_en' => 'Siem Reap',
                'location_km' => 'សៀមរាប',
                'type' => 'full_time',
                'description_en' => "Work with Verde Construction on the delivery of Sunrise Terrace, coordinating contractors, quality checks and the construction programme.",
                'description_km' => "ធ្វើការជាមួយ Verde Construction លើការបញ្ចប់ Sunrise Terrace ដោយសម្របសម្រួលអ្នកទទួលខុសត្រូវ ការត្រួតពិនិត្យគុណភាព និងកាលវិភាគសាងសង់។",
                'responsibilities_en' => "Coordinate daily site works\nReview drawings and submittals\nTrack programme and quality\nReport progress to the project manager",
                'responsibilities_km' => "សម្របសម្រួលការងារប្រចាំថ្ងៃនៅគេហទំព័រ\nពិនិត្យគំនូស និងឯកសារបញ្ជូន\nតាមដានកាលវិភាគ និងគុណភាព\nរាយការណ៍ដំណើរការទៅអ្នកគ្រប់គ្រងគម្រោង",
                'requirements_en' => "Degree in civil engineering\n2+ years of site experience\nAble to read technical drawings\nWilling to be based in Siem Reap",
                'requirements_km' => "និទ្ទេសវិស្វកម្មស៊ីវ៉ិល\nបទពិសោធន៍គេហទំព័រ ២ ឆ្នាំឡើង\nអាចអានគំនូសបច្ចេកទេស\nព្រមធ្វើការនៅសៀមរាប",
            ],
            [
                'title_en' => 'Sales Executive',
                'title_km' => 'នាយកលក់',
                'slug' => 'sales-executive',
                'department' => 'sales',
                'location_en' => 'Phnom Penh',
                'location_km' => 'ភ្នំពេញ',
                'type' => 'full_time',
                'description_en' => "Help families find a home at our residential communities, from first viewing to handover, and keep our sales gallery welcoming and organised.",
                'description_km' => "ជួយគ្រួសារក្នុងការស្វែងរកផ្ទះនៅសហគមន៍លំនៅដ្ឋានរបស់យើង ចាប់ពីការមើលដំបូងដល់ការប្រគល់ និងរក្សាសាលលក់ឱ្យមានភាពរស់រវើក និងរៀបចំល្អ។",
                'responsibilities_en' => "Welcome and qualify visitors\nArrange viewings and follow up\nPrepare sales documents\nCoordinate with the handover team",
                'responsibilities_km' => "ស្វាគមន៍ និងវាយតម្លៃអតិថិជន\nរៀបចំការមើលផ្ទះ និងតាមដាន\nរៀបចំឯកសារលក់\nសម្របសម្រួលជាមួយក្រុមប្រគល់",
                'requirements_en' => "Experience in sales or hospitality\nExcellent Khmer and English\nConfident with numbers and CRM tools\nWeekend availability",
                'requirements_km' => "បទពិសោធន៍ក្នុងការលក់ ឬសេវាភ្ញ័ន\nភាសាខ្មែរ និងអង់គ្លេសល្អ\nមានទំនុកចិត្តលើលេខ និងឧបករណ៍ CRM\nអាចធ្វើការចុងសប្តាហ៍",
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}