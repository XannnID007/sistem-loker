<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\Recommendation;
use App\Services\RecommendationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Jembatan Karir',
            'email' => 'admin@jembatankarir.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create sample mitra users
        $mitras = [
            [
                'name' => 'PT Teknologi Inklusif',
                'email' => 'hr@teknologiinklusif.com',
                'password' => Hash::make('password'),
                'role' => 'mitra',
                'company_name' => 'PT Teknologi Inklusif',
                'company_description' => 'Perusahaan teknologi yang fokus pada pengembangan software inklusif untuk penyandang disabilitas.',
                'contact_person' => 'Sarah Johnson',
                'contact_phone' => '021-555-0123',
                'contact_email' => 'hr@teknologiinklusif.com',
                'status' => 'active',
            ],
            [
                'name' => 'CV Digital Solutions',
                'email' => 'info@digitalsolutions.com',
                'password' => Hash::make('password'),
                'role' => 'mitra',
                'company_name' => 'CV Digital Solutions',
                'company_description' => 'Perusahaan konsultan IT yang menyediakan solusi digital untuk berbagai industri.',
                'contact_person' => 'Ahmad Rahman',
                'contact_phone' => '021-555-0456',
                'contact_email' => 'info@digitalsolutions.com',
                'status' => 'active',
            ],
            [
                'name' => 'PT Retail Inklusif',
                'email' => 'careers@retailinklusif.com',
                'password' => Hash::make('password'),
                'role' => 'mitra',
                'company_name' => 'PT Retail Inklusif',
                'company_description' => 'Rantai retail yang berkomitmen untuk memberikan kesempatan kerja yang inklusif.',
                'contact_person' => 'Budi Santoso',
                'contact_phone' => '021-555-0789',
                'contact_email' => 'careers@retailinklusif.com',
                'status' => 'active',
            ],
        ];

        foreach ($mitras as $mitra) {
            User::create($mitra);
        }

        // Create sample pelamar users
        $pelamars = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@example.com',
                'password' => Hash::make('password'),
                'role' => 'pelamar',
                'disability_type' => 'Tuna Netra',
                'disability_description' => 'Memiliki keterbatasan penglihatan sejak lahir, namun memiliki kemampuan yang baik dalam teknologi.',
                'skills' => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Git'],
                'experience' => 'Pengalaman 2 tahun sebagai web developer di perusahaan startup.',
                'education' => 'S1 Teknik Informatika',
                'certificates' => ['Laravel Certification', 'Web Accessibility Course'],
                'preferences' => [
                    'preferred_locations' => ['Jakarta', 'Bandung'],
                    'preferred_job_types' => ['fulltime', 'parttime'],
                    'salary_expectation' => '5000000-8000000'
                ],
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@example.com',
                'password' => Hash::make('password'),
                'role' => 'pelamar',
                'disability_type' => 'Tuna Rungu',
                'disability_description' => 'Memiliki keterbatasan pendengaran, namun sangat terampil dalam komunikasi tertulis dan desain grafis.',
                'skills' => ['Adobe Photoshop', 'Adobe Illustrator', 'Figma', 'UI/UX Design', 'HTML/CSS'],
                'experience' => 'Pengalaman 1 tahun sebagai graphic designer freelance.',
                'education' => 'D3 Desain Grafis',
                'certificates' => ['Adobe Creative Suite Certification', 'UI/UX Design Course'],
                'preferences' => [
                    'preferred_locations' => ['Jakarta', 'Surabaya'],
                    'preferred_job_types' => ['fulltime', 'freelance'],
                    'salary_expectation' => '4000000-6000000'
                ],
            ],
            [
                'name' => 'Budi Prasetyo',
                'email' => 'budi@example.com',
                'password' => Hash::make('password'),
                'role' => 'pelamar',
                'disability_type' => 'Tuna Daksa',
                'disability_description' => 'Menggunakan kursi roda, namun sangat terampil dalam administrasi dan customer service.',
                'skills' => ['Microsoft Office', 'Customer Service', 'Data Entry', 'Administration', 'English'],
                'experience' => 'Pengalaman 3 tahun sebagai admin di perusahaan retail.',
                'education' => 'SMA',
                'certificates' => ['Customer Service Certification', 'Microsoft Office Specialist'],
                'preferences' => [
                    'preferred_locations' => ['Jakarta'],
                    'preferred_job_types' => ['fulltime'],
                    'salary_expectation' => '3000000-5000000'
                ],
            ],
        ];

        foreach ($pelamars as $pelamar) {
            User::create($pelamar);
        }

        // Create sample jobs
        $jobs = [
            [
                'mitra_id' => 2, // PT Teknologi Inklusif
                'title' => 'Web Developer (PHP/Laravel)',
                'description' => 'Kami mencari web developer yang berpengalaman dengan PHP dan Laravel untuk mengembangkan aplikasi web inklusif.',
                'requirements' => 'Minimal 1 tahun pengalaman dengan PHP dan Laravel, memahami konsep MVC, familiar dengan Git.',
                'responsibilities' => 'Mengembangkan aplikasi web, melakukan testing, berkolaborasi dengan tim.',
                'type' => 'fulltime',
                'location' => 'Jakarta Selatan',
                'salary_min' => '6000000',
                'salary_max' => '10000000',
                'salary_type' => 'monthly',
                'benefits' => ['BPJS Kesehatan', 'BPJS Ketenagakerjaan', 'Tunjangan Transport', 'Tunjangan Makan'],
                'skills_required' => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Git'],
                'disability_friendly_features' => ['Screen Reader Support', 'Keyboard Navigation', 'Remote Work Option'],
                'experience_level' => 'junior',
                'education_level' => 's1',
                'vacancy_count' => 2,
            ],
            [
                'mitra_id' => 2,
                'title' => 'UI/UX Designer',
                'description' => 'Kami mencari UI/UX designer yang kreatif untuk merancang interface yang inklusif dan mudah diakses.',
                'requirements' => 'Minimal 1 tahun pengalaman di bidang UI/UX design, menguasai Figma dan Adobe Creative Suite.',
                'responsibilities' => 'Merancang wireframe dan prototype, melakukan user research, berkolaborasi dengan developer.',
                'type' => 'fulltime',
                'location' => 'Jakarta Selatan',
                'salary_min' => '5000000',
                'salary_max' => '8000000',
                'salary_type' => 'monthly',
                'benefits' => ['BPJS Kesehatan', 'BPJS Ketenagakerjaan', 'Tunjangan Transport'],
                'skills_required' => ['Figma', 'Adobe Photoshop', 'Adobe Illustrator', 'UI/UX Design'],
                'disability_friendly_features' => ['Accessible Design Guidelines', 'Screen Reader Compatibility'],
                'experience_level' => 'junior',
                'education_level' => 'd3',
                'vacancy_count' => 1,
            ],
            [
                'mitra_id' => 3, // CV Digital Solutions
                'title' => 'Data Entry Specialist',
                'description' => 'Kami mencari data entry specialist yang teliti dan terampil dalam mengelola data.',
                'requirements' => 'Terampil menggunakan Microsoft Office, teliti dan cepat dalam mengetik.',
                'responsibilities' => 'Memasukkan dan mengelola data, melakukan validasi data, membuat laporan.',
                'type' => 'parttime',
                'location' => 'Bandung',
                'salary_min' => '3000000',
                'salary_max' => '4500000',
                'salary_type' => 'monthly',
                'benefits' => ['BPJS Kesehatan', 'Tunjangan Transport'],
                'skills_required' => ['Microsoft Excel', 'Microsoft Word', 'Data Entry', 'Typing Speed'],
                'disability_friendly_features' => ['Ergonomic Workstation', 'Flexible Working Hours'],
                'experience_level' => 'entry',
                'education_level' => 'sma',
                'vacancy_count' => 3,
            ],
            [
                'mitra_id' => 4, // PT Retail Inklusif
                'title' => 'Customer Service Representative',
                'description' => 'Kami mencari customer service yang ramah dan sabar untuk melayani pelanggan.',
                'requirements' => 'Komunikasi yang baik, sabar dan ramah, menguasai bahasa Indonesia dan Inggris.',
                'responsibilities' => 'Melayani pelanggan, menangani keluhan, memberikan informasi produk.',
                'type' => 'fulltime',
                'location' => 'Jakarta Pusat',
                'salary_min' => '3500000',
                'salary_max' => '5000000',
                'salary_type' => 'monthly',
                'benefits' => ['BPJS Kesehatan', 'BPJS Ketenagakerjaan', 'Tunjangan Transport', 'Komisi'],
                'skills_required' => ['Customer Service', 'Communication', 'English', 'Problem Solving'],
                'disability_friendly_features' => ['Wheelchair Accessible', 'Assistive Technology Support'],
                'experience_level' => 'entry',
                'education_level' => 'sma',
                'vacancy_count' => 5,
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }

        // Create sample applications
        $applications = [
            [
                'job_id' => 1,
                'pelamar_id' => 5, // Ahmad Fauzi
                'cover_letter' => 'Saya sangat tertarik dengan posisi Web Developer di PT Teknologi Inklusif. Saya memiliki pengalaman 2 tahun dengan PHP dan Laravel, dan sangat tertarik dengan misi perusahaan untuk membuat teknologi yang inklusif.',
                'status' => 'shortlisted',
            ],
            [
                'job_id' => 2,
                'pelamar_id' => 6, // Siti Nurhaliza
                'cover_letter' => 'Sebagai seorang designer yang memiliki keterbatasan pendengaran, saya sangat memahami pentingnya desain yang inklusif dan mudah diakses.',
                'status' => 'reviewed',
            ],
            [
                'job_id' => 3,
                'pelamar_id' => 7, // Budi Prasetyo
                'cover_letter' => 'Saya memiliki pengalaman 3 tahun sebagai admin dan sangat terampil dalam data entry. Saya yakin dapat memberikan kontribusi yang baik untuk perusahaan.',
                'status' => 'pending',
            ],
        ];

        foreach ($applications as $application) {
            Application::create($application);
        }

        // Generate recommendations for pelamars
        $recommendationService = app(RecommendationService::class);
        $pelamars = User::where('role', 'pelamar')->get();
        
        foreach ($pelamars as $pelamar) {
            $recommendationService->generateRecommendations($pelamar);
        }
    }
}
