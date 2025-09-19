<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Hash;

class MitraAndJobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5 Mitra accounts
        $mitras = [
            [
                'name' => 'PT Tech Solutions Indonesia',
                'email' => 'hr@techsolutions.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'status' => 'active',
                'company_name' => 'PT Tech Solutions Indonesia',
                'contact_person' => 'Sarah Johnson',
                'contact_email' => 'hr@techsolutions.id',
                'npwp' => '12.345.678.9-123.456',
                'business_field' => 'Teknologi Informasi',
                'company_address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'contact_phone' => '021-555-0123',
                'company_description' => 'Perusahaan teknologi terkemuka yang fokus pada pengembangan software dan solusi digital untuk berbagai industri.',
                'company_website' => 'https://techsolutions.id',
            ],
            [
                'name' => 'PT Digital Creative Studio',
                'email' => 'careers@digitalcreative.co.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'status' => 'active',
                'company_name' => 'PT Digital Creative Studio',
                'contact_person' => 'Ahmad Rahman',
                'contact_email' => 'careers@digitalcreative.co.id',
                'npwp' => '12.345.678.9-123.457',
                'business_field' => 'Desain & Kreatif',
                'company_address' => 'Jl. Thamrin No. 45, Jakarta Pusat',
                'contact_phone' => '021-555-0124',
                'company_description' => 'Studio kreatif yang mengkhususkan diri dalam desain grafis, UI/UX, dan konten digital yang inovatif.',
                'company_website' => 'https://digitalcreative.co.id',
            ],
            [
                'name' => 'PT Finance Pro Indonesia',
                'email' => 'hr@financepro.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'status' => 'active',
                'company_name' => 'PT Finance Pro Indonesia',
                'contact_person' => 'Budi Santoso',
                'contact_email' => 'hr@financepro.id',
                'npwp' => '12.345.678.9-123.458',
                'business_field' => 'Keuangan & Perbankan',
                'company_address' => 'Jl. Gatot Subroto No. 67, Jakarta Selatan',
                'contact_phone' => '021-555-0125',
                'company_description' => 'Perusahaan jasa keuangan yang berkomitmen untuk memberikan solusi finansial yang inklusif dan ramah disabilitas.',
                'company_website' => 'https://financepro.id',
            ],
            [
                'name' => 'PT Healthcare Solutions',
                'email' => 'careers@healthcare.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'status' => 'active',
                'company_name' => 'PT Healthcare Solutions',
                'contact_person' => 'Dr. Siti Nurhaliza',
                'contact_email' => 'careers@healthcare.id',
                'npwp' => '12.345.678.9-123.459',
                'business_field' => 'Kesehatan & Medis',
                'company_address' => 'Jl. Rasuna Said No. 89, Jakarta Selatan',
                'contact_phone' => '021-555-0126',
                'company_description' => 'Perusahaan kesehatan yang mengembangkan teknologi medis dan layanan kesehatan yang aksesibel untuk semua kalangan.',
                'company_website' => 'https://healthcare.id',
            ],
            [
                'name' => 'PT Education First Indonesia',
                'email' => 'hr@educationfirst.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'status' => 'active',
                'company_name' => 'PT Education First Indonesia',
                'contact_person' => 'Maria Garcia',
                'contact_email' => 'hr@educationfirst.id',
                'npwp' => '12.345.678.9-123.460',
                'business_field' => 'Pendidikan & Pelatihan',
                'company_address' => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
                'contact_phone' => '021-555-0127',
                'company_description' => 'Lembaga pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas dan inklusif untuk semua siswa.',
                'company_website' => 'https://educationfirst.id',
            ],
        ];

        // Create mitra accounts
        foreach ($mitras as $mitraData) {
            $mitra = User::create($mitraData);
            
            // Create 3 jobs for each mitra
            $this->createJobsForMitra($mitra);
        }
    }

    private function createJobsForMitra(User $mitra)
    {
        $jobs = [];

        switch ($mitra->company_name) {
            case 'PT Tech Solutions Indonesia':
                $jobs = [
                    [
                        'title' => 'Frontend Developer',
                        'description' => 'Mengembangkan aplikasi web yang responsif dan user-friendly menggunakan teknologi modern seperti React, Vue.js, dan Tailwind CSS.',
                        'requirements' => 'S1 Teknik Informatika atau bidang terkait, pengalaman minimal 1 tahun dalam pengembangan frontend, menguasai HTML, CSS, JavaScript, dan framework modern.',
                        'responsibilities' => 'Mengembangkan UI/UX yang menarik, mengoptimalkan performa aplikasi, berkolaborasi dengan tim backend, dan memastikan kompatibilitas cross-browser.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 8000000,
                        'salary_max' => 15000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 10,
                        'skills_required' => json_encode(['React', 'Vue.js', 'JavaScript', 'HTML', 'CSS', 'Tailwind CSS']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(30),
                    ],
                    [
                        'title' => 'Backend Developer',
                        'description' => 'Mengembangkan API dan sistem backend yang robust menggunakan Laravel, Node.js, dan database management.',
                        'requirements' => 'S1 Teknik Informatika, pengalaman minimal 2 tahun dalam pengembangan backend, menguasai PHP, Laravel, MySQL, dan RESTful API.',
                        'responsibilities' => 'Mengembangkan API yang scalable, mengoptimalkan database, mengimplementasikan security best practices, dan melakukan code review.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 12000000,
                        'salary_max' => 20000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 8,
                        'skills_required' => json_encode(['PHP', 'Laravel', 'MySQL', 'RESTful API', 'Git', 'Docker']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(25),
                    ],
                    [
                        'title' => 'UI/UX Designer',
                        'description' => 'Mendesain interface yang user-friendly dan accessible untuk berbagai platform digital.',
                        'requirements' => 'S1 Desain Grafis atau bidang terkait, pengalaman minimal 1 tahun dalam UI/UX design, menguasai Figma, Adobe Creative Suite, dan prinsip design thinking.',
                        'responsibilities' => 'Membuat wireframe dan prototype, melakukan user research, mengoptimalkan user experience, dan berkolaborasi dengan tim development.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 7000000,
                        'salary_max' => 12000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 12,
                        'skills_required' => json_encode(['Figma', 'Adobe XD', 'Sketch', 'Design Thinking', 'Prototyping']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(35),
                    ],
                ];
                break;

            case 'PT Digital Creative Studio':
                $jobs = [
                    [
                        'title' => 'Graphic Designer',
                        'description' => 'Membuat desain visual yang kreatif dan menarik untuk berbagai media digital dan print.',
                        'requirements' => 'S1 Desain Grafis atau seni rupa, pengalaman minimal 1 tahun dalam graphic design, menguasai Adobe Creative Suite dan prinsip desain.',
                        'responsibilities' => 'Membuat desain untuk social media, branding, dan marketing materials, mengoptimalkan file untuk berbagai platform, dan berkolaborasi dengan tim kreatif.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 6000000,
                        'salary_max' => 10000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 15,
                        'skills_required' => json_encode(['Adobe Photoshop', 'Adobe Illustrator', 'Adobe InDesign', 'Typography', 'Color Theory']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(28),
                    ],
                    [
                        'title' => 'Motion Graphics Designer',
                        'description' => 'Membuat animasi dan motion graphics yang dinamis untuk video content dan digital advertising.',
                        'requirements' => 'S1 Desain Grafis atau animasi, pengalaman minimal 2 tahun dalam motion graphics, menguasai After Effects, Premiere Pro, dan teknik animasi.',
                        'responsibilities' => 'Membuat animasi untuk video content, motion graphics untuk advertising, mengoptimalkan file untuk berbagai platform, dan berkolaborasi dengan tim video.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 8000000,
                        'salary_max' => 14000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 10,
                        'skills_required' => json_encode(['After Effects', 'Premiere Pro', 'Cinema 4D', 'Animation', 'Video Editing']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(32),
                    ],
                    [
                        'title' => 'Web Designer',
                        'description' => 'Mendesain website yang responsif dan user-friendly dengan fokus pada user experience.',
                        'requirements' => 'S1 Desain Grafis atau teknik informatika, pengalaman minimal 1 tahun dalam web design, menguasai HTML, CSS, dan prinsip responsive design.',
                        'responsibilities' => 'Membuat mockup dan prototype website, mengoptimalkan user experience, berkolaborasi dengan developer, dan memastikan accessibility.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Pusat',
                        'salary_min' => 7000000,
                        'salary_max' => 12000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 12,
                        'skills_required' => json_encode(['HTML', 'CSS', 'JavaScript', 'Figma', 'Responsive Design']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(30),
                    ],
                ];
                break;

            case 'PT Finance Pro Indonesia':
                $jobs = [
                    [
                        'title' => 'Financial Analyst',
                        'description' => 'Menganalisis data keuangan dan memberikan rekomendasi strategis untuk pengembangan bisnis.',
                        'requirements' => 'S1 Ekonomi, Akuntansi, atau Manajemen, pengalaman minimal 2 tahun dalam analisis keuangan, menguasai Excel, financial modeling, dan laporan keuangan.',
                        'responsibilities' => 'Menyiapkan laporan keuangan, menganalisis tren bisnis, membuat financial forecast, dan memberikan rekomendasi strategis.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 10000000,
                        'salary_max' => 18000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 8,
                        'skills_required' => json_encode(['Excel', 'Financial Modeling', 'Financial Analysis', 'Accounting', 'PowerPoint']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(25),
                    ],
                    [
                        'title' => 'Customer Service Officer',
                        'description' => 'Memberikan layanan pelanggan yang excellent dan membantu menyelesaikan masalah finansial nasabah.',
                        'requirements' => 'S1 semua jurusan, pengalaman minimal 1 tahun dalam customer service, memiliki komunikasi yang baik dan problem solving skills.',
                        'responsibilities' => 'Menangani keluhan pelanggan, memberikan informasi produk, menyelesaikan masalah transaksi, dan memastikan kepuasan pelanggan.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 5000000,
                        'salary_max' => 8000000,
                        'experience_level' => 'entry',
                        'education_level' => 's1',
                        'max_applicants' => 20,
                        'skills_required' => json_encode(['Customer Service', 'Communication', 'Problem Solving', 'Microsoft Office', 'CRM']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(20),
                    ],
                    [
                        'title' => 'Risk Management Specialist',
                        'description' => 'Mengidentifikasi dan mengelola risiko keuangan untuk memastikan keberlangsungan bisnis.',
                        'requirements' => 'S1 Ekonomi, Statistik, atau Matematika, pengalaman minimal 3 tahun dalam risk management, menguasai analisis risiko dan regulatory compliance.',
                        'responsibilities' => 'Mengidentifikasi risiko bisnis, mengembangkan risk mitigation strategies, memantau compliance, dan menyiapkan laporan risiko.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 15000000,
                        'salary_max' => 25000000,
                        'experience_level' => 'senior',
                        'education_level' => 's1',
                        'max_applicants' => 6,
                        'skills_required' => json_encode(['Risk Analysis', 'Compliance', 'Statistical Analysis', 'Regulatory Knowledge', 'Reporting']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(35),
                    ],
                ];
                break;

            case 'PT Healthcare Solutions':
                $jobs = [
                    [
                        'title' => 'Medical Software Developer',
                        'description' => 'Mengembangkan software dan aplikasi untuk kebutuhan medis dan kesehatan.',
                        'requirements' => 'S1 Teknik Informatika atau bidang terkait, pengalaman minimal 2 tahun dalam software development, menguasai Python, Java, dan healthcare standards.',
                        'responsibilities' => 'Mengembangkan aplikasi medis, mengintegrasikan dengan sistem kesehatan, memastikan compliance dengan standar medis, dan melakukan testing.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 12000000,
                        'salary_max' => 20000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 8,
                        'skills_required' => json_encode(['Python', 'Java', 'Healthcare Standards', 'Database', 'API Development']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(30),
                    ],
                    [
                        'title' => 'Healthcare Data Analyst',
                        'description' => 'Menganalisis data kesehatan untuk meningkatkan kualitas layanan medis.',
                        'requirements' => 'S1 Statistik, Informatika, atau Kesehatan, pengalaman minimal 1 tahun dalam data analysis, menguasai SQL, Python, dan tools analisis data.',
                        'responsibilities' => 'Menganalisis data pasien, membuat laporan kesehatan, mengidentifikasi tren medis, dan memberikan insight untuk pengembangan layanan.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 8000000,
                        'salary_max' => 14000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 10,
                        'skills_required' => json_encode(['SQL', 'Python', 'Data Analysis', 'Healthcare Data', 'Statistical Analysis']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(28),
                    ],
                    [
                        'title' => 'Medical Device Technician',
                        'description' => 'Memelihara dan memperbaiki peralatan medis untuk memastikan kelancaran operasional.',
                        'requirements' => 'S1 Teknik Biomedis atau Elektro, pengalaman minimal 2 tahun dalam maintenance peralatan medis, menguasai troubleshooting dan safety protocols.',
                        'responsibilities' => 'Memelihara peralatan medis, melakukan troubleshooting, memastikan safety standards, dan memberikan training kepada staff medis.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 7000000,
                        'salary_max' => 12000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 12,
                        'skills_required' => json_encode(['Medical Equipment', 'Troubleshooting', 'Safety Protocols', 'Technical Documentation', 'Training']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(25),
                    ],
                ];
                break;

            case 'PT Education First Indonesia':
                $jobs = [
                    [
                        'title' => 'Special Education Teacher',
                        'description' => 'Mengajar dan mendidik siswa dengan kebutuhan khusus dalam lingkungan yang inklusif.',
                        'requirements' => 'S1 Pendidikan Khusus atau Psikologi, pengalaman minimal 2 tahun dalam special education, memiliki sertifikasi mengajar dan pemahaman tentang kebutuhan khusus.',
                        'responsibilities' => 'Mengembangkan kurikulum individual, memberikan pembelajaran yang disesuaikan, berkolaborasi dengan orang tua, dan memantau perkembangan siswa.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 6000000,
                        'salary_max' => 10000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 15,
                        'skills_required' => json_encode(['Special Education', 'Curriculum Development', 'Student Assessment', 'Parent Communication', 'Inclusive Teaching']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(30),
                    ],
                    [
                        'title' => 'Educational Technology Specialist',
                        'description' => 'Mengembangkan dan mengimplementasikan teknologi pendidikan untuk meningkatkan kualitas pembelajaran.',
                        'requirements' => 'S1 Teknik Informatika atau Pendidikan, pengalaman minimal 1 tahun dalam edtech, menguasai learning management systems dan digital tools.',
                        'responsibilities' => 'Mengembangkan platform pembelajaran digital, memberikan training teknologi kepada guru, mengoptimalkan sistem pembelajaran, dan memantau penggunaan teknologi.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 8000000,
                        'salary_max' => 14000000,
                        'experience_level' => 'junior',
                        'education_level' => 's1',
                        'max_applicants' => 10,
                        'skills_required' => json_encode(['Learning Management System', 'Digital Tools', 'Training', 'Educational Technology', 'Content Development']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(32),
                    ],
                    [
                        'title' => 'School Counselor',
                        'description' => 'Memberikan bimbingan dan konseling kepada siswa untuk mendukung perkembangan akademik dan sosial.',
                        'requirements' => 'S1 Psikologi atau Bimbingan Konseling, pengalaman minimal 2 tahun dalam school counseling, memiliki lisensi konseling dan pemahaman tentang perkembangan anak.',
                        'responsibilities' => 'Memberikan konseling individual dan kelompok, mengembangkan program bimbingan, berkolaborasi dengan guru dan orang tua, dan memantau kesejahteraan siswa.',
                        'type' => 'fulltime',
                        'location' => 'Jakarta Selatan',
                        'salary_min' => 7000000,
                        'salary_max' => 12000000,
                        'experience_level' => 'mid',
                        'education_level' => 's1',
                        'max_applicants' => 8,
                        'skills_required' => json_encode(['Counseling', 'Psychology', 'Student Development', 'Crisis Intervention', 'Parent Communication']),
                        'benefits' => json_encode(['BPJS Kesehatan & Ketenagakerjaan', 'Tunjangan Transportasi & Makan', 'Program Pengembangan Karir', 'Lingkungan Kerja Inklusif']),
                        'disability_friendly_features' => json_encode(['Aksesibilitas Lengkap', 'Dukungan Khusus', 'Tim Inklusif', 'Kesempatan Setara']),
                        'deadline' => now()->addDays(28),
                    ],
                ];
                break;
        }

        // Create jobs for the mitra
        foreach ($jobs as $jobData) {
            $jobData['mitra_id'] = $mitra->id;
            $jobData['status'] = 'active';
            Job::create($jobData);
        }
    }
}
