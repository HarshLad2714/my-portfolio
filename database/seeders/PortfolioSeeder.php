<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteProfile;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        SiteProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Harsh Lad',
                'title' => 'Laravel Team Lead & Project Manager',
                'email' => 'hardieslad@gmail.com',
                'phone' => '(972) 607-1397',
                'address' => '69, Silicon Town Chalthan, Surat, Gujarat, India, 394305',
                'summary' => 'Senior Laravel Developer with over 10 years of experience in web development and 8+ years of specialized expertise in Laravel (v5.x through v12.x). Proven track record in leading development teams, architecting scalable backend solutions, and delivering full project lifecycles from concept to deployment. Skilled in MySQL and PostgreSQL optimization, modern PHP standards, CI/CD implementation, and cloud infrastructure (AWS, DigitalOcean). Strong leadership capabilities with a history of mentoring developers and collaborating with cross-functional teams to drive high-performance results.',
                'photo_path' => 'images/harsh.jpg',
            ]
        );

        $this->seedExperiences();
        $this->seedEducation();
        $this->seedProjects();
        $this->seedSkills();
    }

    private function seedExperiences(): void
    {
        Experience::query()->delete();

        $rows = [
            [
                'job_title' => 'Laravel Team Lead & Project Manager',
                'company' => 'Whyphy Technologies',
                'location' => 'Surat',
                'start_date' => '2025-08-01',
                'end_date' => null,
                'is_current' => true,
                'sort_order' => 100,
                'bullets' => [
                    'Led project planning, execution, and delivery across multiple Laravel-based applications.',
                    'Managed a development team, ensuring adherence to timelines and code quality.',
                    'Provided technical mentorship to junior developers.',
                    'Handled server deployment and project releases with auto-deployment and CI/CD pipelines.',
                ],
            ],
            [
                'job_title' => 'Laravel Team Lead',
                'company' => 'Triveni Globalsoft Solution',
                'location' => 'Surat',
                'start_date' => '2023-10-01',
                'end_date' => '2025-08-31',
                'is_current' => false,
                'sort_order' => 90,
                'bullets' => [
                    'Led project planning and delivery for multiple Laravel applications.',
                    'Managed development teams for code quality and timelines.',
                    'Acted as the primary client liaison for requirements and feedback.',
                    'Oversaw third-party API integrations and system architecture decisions.',
                    'Provided technical mentorship to junior staff.',
                ],
            ],
            [
                'job_title' => 'Senior Software Engineer & Team Leader',
                'company' => 'Codesdot Solution',
                'location' => 'Surat',
                'start_date' => '2022-06-01',
                'end_date' => '2023-10-31',
                'is_current' => false,
                'sort_order' => 80,
                'bullets' => [
                    'Directed project lifecycles from planning to deployment with a focus on Laravel and PHP.',
                    'Coordinated with clients to gather requirements and communicate progress.',
                    'Supervised a team of developers and conducted code reviews.',
                    'Executed complex third-party integrations with external services and APIs.',
                    'Fostered a collaborative team environment with technical guidance.',
                ],
            ],
            [
                'job_title' => 'Senior Software Engineer',
                'company' => 'WeEnggs Technology',
                'location' => 'Surat',
                'start_date' => '2020-08-01',
                'end_date' => '2022-06-30',
                'is_current' => false,
                'sort_order' => 70,
                'bullets' => [
                    'Developed and maintained advanced Laravel applications with RESTful APIs.',
                    'Participated in database schema design and optimization for performance.',
                    'Collaborated with frontend teams to integrate backend logic seamlessly.',
                    'Resolved performance bottlenecks and enhanced code scalability.',
                    'Supported deployment processes and server-level troubleshooting.',
                ],
            ],
            [
                'job_title' => 'Junior Software Engineer & Team Leader',
                'company' => 'Alita Infotech',
                'location' => 'Surat',
                'start_date' => '2018-07-01',
                'end_date' => '2020-07-31',
                'is_current' => false,
                'sort_order' => 60,
                'bullets' => [
                    'Developed web applications using PHP and the CodeIgniter framework.',
                    'Implemented CRUD operations, user authentication, and reporting features.',
                    'Participated in regular code reviews and debugging sessions.',
                    'Integrated third-party services and maintained clean, scalable code.',
                ],
            ],
            [
                'job_title' => 'Junior Software Engineer',
                'company' => 'Freelance',
                'location' => 'Surat',
                'start_date' => '2016-06-01',
                'end_date' => '2018-06-30',
                'is_current' => false,
                'sort_order' => 50,
                'bullets' => [
                    'Developed web applications using PHP and the CodeIgniter framework.',
                    'Implemented CRUD operations, user authentication, and reporting features.',
                    'Participated in regular code reviews and debugging sessions.',
                    'Integrated third-party services and maintained clean, scalable code.',
                ],
            ],
        ];

        foreach ($rows as $row) {
            Experience::query()->create($row);
        }
    }

    private function seedEducation(): void
    {
        Education::query()->delete();

        Education::query()->create([
            'degree' => 'Integrated M.Sc. IT',
            'institution' => 'Uka Tarsadiya University',
            'location' => 'Bardoli, Surat',
            'start_date' => '2014-06-01',
            'end_date' => '2019-05-31',
            'sort_order' => 10,
        ]);
    }

    private function seedProjects(): void
    {
        Project::query()->delete();

        $laravel = [
            ['The Birla White Experts Clubs', 'Laravel'],
            ['Swoopos', 'Laravel'],
            ['POLYGOGO (Client)', 'Laravel'],
            ['Coach Culture', 'Laravel'],
            ['ApkaMD', 'Laravel'],
            ['Tennis Franke', 'Laravel'],
            ['School Management System', 'Laravel'],
            ['Mansoor Traveling', 'Laravel'],
            ['Smartshifts', 'Laravel'],
            ['Tastyhasty', 'Laravel / Vue.js'],
            ['Food Foundry', 'Laravel / Vue.js'],
            ['ILH — QUIZ', 'Laravel'],
            ['Zappads', 'Laravel'],
            ['Clinicalimprove', 'Laravel'],
            ['Viabox', 'Laravel'],
            ['Ding', 'Laravel'],
            ['Shishkabas — Touchpaysa', 'Laravel + Vue.js'],
            ['KHMS (Kribhco Hospital Management System)', 'Laravel'],
            ['KRES (Kribhco E-Seva)', 'Laravel'],
            ['LeoCoats', 'Laravel'],
            ['WasteShield', 'Laravel'],
            ['Bekon', 'Laravel'],
            ['EComPort (in-house product similar to Shopify)', 'Laravel'],
            ['SAMP — TYT', 'Laravel'],
            ['IIMS (Integrated Institute Management System)', 'Laravel'],
            ['MCTC (Habit Tracker)', 'Laravel'],
        ];

        $codeigniter = [
            ['FASIL HRMS', 'CodeIgniter'],
            ['MARG LOAN', 'CodeIgniter'],
            ['Samaj (Community)', 'CodeIgniter'],
            ['Whiz Nut', 'CodeIgniter'],
            ['Prathiya Loan', 'CodeIgniter'],
            ['Archna Academy', 'CodeIgniter'],
            ['Sleep Times', 'CodeIgniter'],
            ['Gdigadiga', 'CodeIgniter'],
            ['AussieMobileskips', 'CodeIgniter'],
            ['PMS', 'CodeIgniter'],
        ];

        $corePhp = [
            ['POLYGOGO (Admin)', 'Core PHP'],
            ['The Maintenance Team (TMT)', 'Core PHP'],
            ['Contractor Foreman', 'Core PHP'],
            ['Open EMR', 'Core PHP'],
            ['Jobstar Australia', 'Core PHP'],
            ['Ron Maenchhe', 'Core PHP'],
        ];

        $other = [
            ['AMS', 'Vue.js'],
            ['Radianmeet', 'Symfony & React'],
        ];

        $order = 0;
        foreach ($laravel as [$title, $stack]) {
            Project::query()->create([
                'title' => $title,
                'stack' => $stack,
                'category' => 'laravel',
                'sort_order' => ++$order,
            ]);
        }
        $order = 0;
        foreach ($codeigniter as [$title, $stack]) {
            Project::query()->create([
                'title' => $title,
                'stack' => $stack,
                'category' => 'codeigniter',
                'sort_order' => ++$order,
            ]);
        }
        $order = 0;
        foreach ($corePhp as [$title, $stack]) {
            Project::query()->create([
                'title' => $title,
                'stack' => $stack,
                'category' => 'core_php',
                'sort_order' => ++$order,
            ]);
        }
        $order = 0;
        foreach ($other as [$title, $stack]) {
            Project::query()->create([
                'title' => $title,
                'stack' => $stack,
                'category' => 'other',
                'sort_order' => ++$order,
            ]);
        }
    }

    private function seedSkills(): void
    {
        Skill::query()->delete();

        $groups = [
            'core' => [
                'PHP', 'Laravel', 'CodeIgniter', 'HTML', 'CSS', 'jQuery', 'JavaScript',
                'MySQL', 'Docker', 'Vue.js', 'React', 'Database design', 'PostgreSQL',
            ],
            'task_management' => [
                'GitHub', 'Gitpod', 'GitLab', 'Jira', 'Asana', 'ClickUp', 'Trello', 'Bitbucket',
            ],
            'deployment' => [
                'Shared hosting', 'VPS with SSL and firewall configuration', 'AWS', 'DigitalOcean', 'CI/CD',
            ],
            'ai' => [
                'ChatGPT', 'Grok', 'Cursor', 'Google Antigravity', 'GitHub Copilot',
            ],
            'language' => [
                'English', 'Hindi', 'Gujarati',
            ],
            'hobby' => [
                'Cricket', 'Table tennis', 'Volleyball',
            ],
        ];

        $sort = 0;
        foreach ($groups as $category => $names) {
            foreach ($names as $name) {
                Skill::query()->create([
                    'name' => $name,
                    'category' => $category,
                    'sort_order' => ++$sort,
                ]);
            }
        }
    }
}
