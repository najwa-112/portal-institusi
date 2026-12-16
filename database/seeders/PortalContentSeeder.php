<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudentAchievement;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    /**
     * Seed initial content for the Poliban institutional portal.
     */
    public function run(): void
    {
        $adminId = User::query()->where('role', 'admin')->value('id');

        $this->seedHeroSlides();
        $this->seedPages();
        $this->seedPosts($adminId);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedTestimonials();
        $this->seedSiteLinks();
        $this->seedStudentAchievements($adminId);
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'badge' => 'Portal Resmi',
                'title' => 'Portal Institusi Politeknik Negeri Banjarmasin',
                'subtitle' => 'Pusat informasi resmi kampus bagi calon mahasiswa, mahasiswa, orang tua, dan masyarakat umum mengenai pendidikan vokasi di Politeknik Negeri Banjarmasin.',
                'cta_label' => 'Jelajahi Profil Kampus',
                'cta_url' => '/profil',
                'secondary_label' => 'Lihat Program Studi',
                'secondary_url' => '/program-studi',
                'sort_order' => 1,
            ],
            [
                'badge' => 'Akademik Vokasi',
                'title' => 'Pendidikan Vokasi Terapan dan Berdaya Saing',
                'subtitle' => 'Informasi jurusan, program studi terapan, serta sarana prasarana pembelajaran praktik untuk mendukung kompetensi mahasiswa.',
                'cta_label' => 'Daftar Program Studi',
                'cta_url' => '/program-studi',
                'secondary_label' => 'Fasilitas Kampus',
                'secondary_url' => '/fasilitas',
                'sort_order' => 2,
            ],
            [
                'badge' => 'Informasi Kampus',
                'title' => 'Berita Terkini dan Pengumuman Akademik',
                'subtitle' => 'Ikuti perkembangan informasi kegiatan akademik, nonakademik, serta pengumuman terbaru di lingkungan Politeknik Negeri Banjarmasin.',
                'cta_label' => 'Baca Berita Kampus',
                'cta_url' => '/berita',
                'secondary_label' => 'Profil Institusi',
                'secondary_url' => '/profil',
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                $slide + ['is_active' => true]
            );
        }
    }

    private function seedPages(): void
    {
        Page::query()->updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'title' => 'Sambutan Pimpinan',
                'section' => 'sambutan',
                'content' => 'Selamat datang di Portal Institusi Politeknik Negeri Banjarmasin. Melalui portal informasi ini, kami berkomitmen menghadirkan keterbukaan informasi akademik dan layanan kampus yang mudah diakses oleh seluruh masyarakat.',
                'meta' => [
                    'name' => 'Direktur Politeknik Negeri Banjarmasin',
                    'role' => 'Direktur Politeknik Negeri Banjarmasin',
                ],
                'is_published' => true,
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'sejarah'],
            [
                'title' => 'Sejarah Politeknik Negeri Banjarmasin',
                'section' => 'profil',
                'content' => "Politeknik Negeri Banjarmasin (Poliban) merupakan institusi pendidikan tinggi vokasi yang berperan dalam menyelenggarakan pendidikan terapan guna menghasilkan sumber daya manusia yang kompeten dan siap kerja.\n\nPoliban terus mengembangkan jurusan, program studi, serta sarana pembelajaran untuk menjawab kebutuhan masyarakat dan dunia industri.",
                'meta' => null,
                'is_published' => true,
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Visi dan Misi',
                'section' => 'visi-misi',
                'content' => 'Menjadi institusi pendidikan tinggi vokasi yang unggul, berkarakter, dan berdaya saing melalui pengembangan ilmu terapan yang relevan dengan kebutuhan masyarakat dan dunia industri.',
                'meta' => [
                    'vision' => 'Menjadi institusi pendidikan tinggi vokasi yang unggul, berkarakter, dan berdaya saing melalui pengembangan ilmu terapan yang relevan dengan kebutuhan masyarakat dan dunia industri.',
                    'missions' => [
                        'Menyelenggarakan pendidikan vokasi yang berkualitas dan berorientasi pada kompetensi praktik serta etika profesional.',
                        'Melaksanakan penelitian terapan dan inovasi teknologi yang bermanfaat bagi pengembangan daerah dan industri.',
                        'Menyelenggarakan pengabdian kepada masyarakat berbasis keahlian terapan sivitas akademika.',
                        'Memperkuat tata kelola institusi yang transparan, akuntabel, serta kemitraan strategis dengan dunia usaha dan dunia industri.',
                    ],
                ],
                'is_published' => true,
            ]
        );
    }

    private function seedPosts(?int $adminId): void
    {
        $posts = [
            [
                'title' => 'Persiapan Kegiatan Perkuliahan Semester Baru di Lingkungan Poliban',
                'slug' => 'persiapan-perkuliahan-semester-baru-poliban',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Ringkasan persiapan jadwal perkuliahan, kesiapan laboratorium praktik, dan layanan informasi akademik bagi mahasiswa.',
                'body' => "Politeknik Negeri Banjarmasin menyiapkan kegiatan perkuliahan semester baru dengan koordinasi jadwal teori dan praktik.\n\nUnit akademik dan pengelola fasilitas memastikan ruang kelas serta laboratorium siap digunakan untuk mendukung pembelajaran vokasi.",
                'status' => 'published',
                'published_at' => '2026-12-10 08:00:00',
            ],
            [
                'title' => 'Pembaruan Sarana Praktikum dan Laboratorium Vokasi Kampus',
                'slug' => 'pembaruan-sarana-praktikum-laboratorium-vokasi',
                'type' => 'berita',
                'category' => 'Kampus',
                'excerpt' => 'Peningkatan kenyamanan ruang praktikum dan perangkat pembelajaran terapan untuk menunjang kegiatan mahasiswa.',
                'body' => "Poliban melakukan pembaruan sarana praktikum guna meningkatkan kualitas pengalaman belajar mahasiswa.\n\nPembaruan ini mencakup penataan ruang praktik dan dukungan perangkat pembelajaran terapan.",
                'status' => 'published',
                'published_at' => '2026-12-08 08:00:00',
            ],
            [
                'title' => 'Pembekalan Kesiapan Karier dan Kolaborasi Industri Bagi Mahasiswa',
                'slug' => 'pembekalan-kesiapan-karier-mahasiswa',
                'type' => 'berita',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Kegiatan pembekalan wawasan dunia kerja dan pengenalan kompetensi industri bagi mahasiswa tingkat akhir.',
                'body' => "Kegiatan pembekalan karier memberikan gambaran mengenai etika profesional, kesiapan portofolio praktik, dan komunikasi di lingkungan kerja.\n\nMahasiswa memperoleh wawasan dari narasumber mitra industri kampus.",
                'status' => 'published',
                'published_at' => '2026-12-05 08:00:00',
            ],
            [
                'title' => 'Pengumuman Jadwal Layanan Administrasi Akademik Kampus',
                'slug' => 'pengumuman-jadwal-layanan-administrasi-akademik',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Pemberitahuan jam operasional layanan informasi akademik dan kemahasiswaan.',
                'body' => "Layanan administrasi akademik melayani sivitas akademika sesuai jadwal operasional yang ditetapkan.\n\nInformasi perubahan jadwal akan diumumkan melalui portal resmi kampus.",
                'status' => 'published',
                'published_at' => '2026-12-12 08:00:00',
            ],
            [
                'title' => 'Pemberitahuan Pemeliharaan Terjadwal Sistem Informasi Portal',
                'slug' => 'pemberitahuan-pemeliharaan-sistem-informasi-portal',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Informasi jadwal pemeliharaan berkala layanan daring dan portal informasi kampus.',
                'body' => "Pemeliharaan sistem informasi dilakukan untuk menjaga keandalan layanan portal kampus.\n\nMohon maaf atas ketidaknyamanan yang mungkin terjadi selama proses pemeliharaan.",
                'status' => 'published',
                'published_at' => '2026-12-06 08:00:00',
            ],
            [
                'title' => 'Informasi Layanan Akses Referensi dan Perpustakaan Kampus',
                'slug' => 'informasi-layanan-perpustakaan-kampus',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Informasi tata cara akses layanan perpustakaan dan ruang baca bagi mahasiswa aktif.',
                'body' => "Perpustakaan kampus menyediakan layanan referensi dan ruang baca untuk mendukung kegiatan akademik.\n\nMahasiswa dapat memanfaatkan layanan sesuai ketentuan yang berlaku.",
                'status' => 'published',
                'published_at' => '2026-12-03 08:00:00',
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['user_id' => $adminId]
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            ['name' => 'Teknik Sipil', 'slug' => 'teknik-sipil', 'code' => 'TS-01', 'level' => 'Diploma III', 'department' => 'Jurusan Teknik Sipil & Kebumian', 'department_description' => 'Kelompok program studi vokasi yang berfokus pada perencanaan, pelaksanaan, dan pengawasan konstruksi.', 'accreditation' => 'Baik Sekali', 'description' => 'Mempelajari dasar rekayasa struktur, manajemen konstruksi, dan praktik survei teknik.', 'sort_order' => 1],
            ['name' => 'Teknik Pertambangan', 'slug' => 'teknik-pertambangan', 'code' => 'TP-01', 'level' => 'Diploma III', 'department' => 'Jurusan Teknik Sipil & Kebumian', 'department_description' => 'Kelompok program studi vokasi yang berfokus pada perencanaan, pelaksanaan, dan pengawasan konstruksi.', 'accreditation' => 'Baik', 'description' => 'Berfokus pada keterampilan teknis lapangan, keselamatan kerja, dan pengujian material.', 'sort_order' => 2],
            ['name' => 'Teknik Mesin', 'slug' => 'teknik-mesin', 'code' => 'TM-01', 'level' => 'Diploma III', 'department' => 'Jurusan Teknik Mesin & Elektro', 'department_description' => 'Kelompok program studi vokasi di bidang rekayasa permesinan, kelistrikan, dan teknologi terapan.', 'accreditation' => 'Baik Sekali', 'description' => 'Mengembangkan kompetensi manufaktur, perawatan mesin industri, dan desain mekanik.', 'sort_order' => 3],
            ['name' => 'Teknologi Informasi', 'slug' => 'teknologi-informasi', 'code' => 'TI-01', 'level' => 'Sarjana Terapan', 'department' => 'Jurusan Teknik Mesin & Elektro', 'department_description' => 'Kelompok program studi vokasi di bidang rekayasa permesinan, kelistrikan, dan teknologi terapan.', 'accreditation' => 'Baik', 'description' => 'Mencakup pengembangan perangkat lunak, jaringan, dan sistem informasi terapan.', 'sort_order' => 4],
            ['name' => 'Akuntansi', 'slug' => 'akuntansi', 'code' => 'AK-01', 'level' => 'Diploma III', 'department' => 'Jurusan Akuntansi & Administrasi Bisnis', 'department_description' => 'Kelompok program studi vokasi di bidang akuntansi, keuangan, dan tata kelola administrasi bisnis.', 'accreditation' => 'Baik Sekali', 'description' => 'Mempelajari penyusunan laporan keuangan, perpajakan terapan, dan sistem informasi akuntansi.', 'sort_order' => 5],
            ['name' => 'Administrasi Bisnis', 'slug' => 'administrasi-bisnis', 'code' => 'AB-01', 'level' => 'Diploma III', 'department' => 'Jurusan Akuntansi & Administrasi Bisnis', 'department_description' => 'Kelompok program studi vokasi di bidang akuntansi, keuangan, dan tata kelola administrasi bisnis.', 'accreditation' => 'Baik', 'description' => 'Berfokus pada operasional perkantoran modern, pemasaran, dan layanan bisnis terapan.', 'sort_order' => 6],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(['slug' => $program['slug']], $program + ['is_active' => true]);
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['name' => 'Gedung Kuliah Terpadu', 'slug' => 'gedung-kuliah-terpadu', 'category' => 'Akademik', 'location' => 'Kampus Poliban', 'description' => 'Ruang perkuliahan untuk mendukung pembelajaran tatap muka, diskusi, dan presentasi akademik.', 'sort_order' => 1],
            ['name' => 'Laboratorium Komputer', 'slug' => 'laboratorium-komputer', 'category' => 'Praktikum', 'location' => 'Kampus Poliban', 'description' => 'Sarana praktikum pemrograman, jaringan komputer, dan pengolahan data.', 'sort_order' => 2],
            ['name' => 'Bengkel dan Workshop Rekayasa', 'slug' => 'bengkel-workshop-rekayasa', 'category' => 'Praktikum', 'location' => 'Kampus Poliban', 'description' => 'Fasilitas praktik keterampilan teknik, pengujian alat, dan proyek terapan mahasiswa.', 'sort_order' => 3],
            ['name' => 'Perpustakaan Kampus', 'slug' => 'perpustakaan-kampus', 'category' => 'Penunjang', 'location' => 'Kampus Poliban', 'description' => 'Koleksi referensi vokasi, ruang baca, dan akses informasi akademik.', 'sort_order' => 4],
            ['name' => 'Aula Pertemuan', 'slug' => 'aula-pertemuan', 'category' => 'Layanan Kampus', 'location' => 'Kampus Poliban', 'description' => 'Ruang serbaguna untuk seminar akademik, pembekalan mahasiswa, dan kegiatan resmi institusi.', 'sort_order' => 5],
            ['name' => 'Sarana Olahraga dan Layanan Mahasiswa', 'slug' => 'sarana-olahraga-layanan-mahasiswa', 'category' => 'Layanan Kampus', 'location' => 'Kampus Poliban', 'description' => 'Area penunjang aktivitas nonakademik mahasiswa dan layanan kampus.', 'sort_order' => 6],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['slug' => $facility['slug']], $facility + ['is_active' => true]);
        }
    }

    private function seedTestimonials(): void
    {
        $items = [
            ['name' => 'Mahasiswa Poliban', 'role' => 'Mahasiswa Aktif', 'quote' => 'Pembelajaran praktik di bengkel dan laboratorium membantu memahami penerapan materi secara langsung.', 'sort_order' => 1],
            ['name' => 'Alumni Poliban', 'role' => 'Alumni', 'quote' => 'Pembiasaan disiplin vokasi dan proyek terapan selama kuliah menjadi bekal saat memasuki dunia kerja.', 'sort_order' => 2],
            ['name' => 'Mitra Industri', 'role' => 'Perwakilan Mitra Industri', 'quote' => 'Lulusan pendidikan vokasi memiliki kesiapan teknis yang baik serta mampu beradaptasi dengan kebutuhan kerja.', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            Testimonial::query()->updateOrCreate(
                ['name' => $item['name'], 'role' => $item['role']],
                $item + ['is_active' => true]
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => '#siakad', 'sort_order' => 1],
            ['label' => 'PMB Online', 'url' => '#pmb', 'sort_order' => 2],
            ['label' => 'E-Learning', 'url' => '#elearning', 'sort_order' => 3],
            ['label' => 'Perpustakaan Digital', 'url' => '#perpustakaan', 'sort_order' => 4],
        ];

        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label'], 'group' => 'sistem-informasi'],
                $link + ['group' => 'sistem-informasi', 'is_active' => true]
            );
        }
    }

    private function seedStudentAchievements(?int $adminId): void
    {
        $items = [
            ['title' => 'Juara Kompetisi Inovasi Teknologi Vokasi', 'slug' => 'juara-kompetisi-inovasi-teknologi-vokasi', 'type' => 'prestasi', 'description' => 'Mahasiswa Poliban meraih prestasi pada kompetisi inovasi teknologi vokasi tingkat regional.', 'event_date' => '2026-10-15', 'is_published' => true],
            ['title' => 'Kegiatan Pengabdian Mahasiswa di Masyarakat', 'slug' => 'kegiatan-pengabdian-mahasiswa-di-masyarakat', 'type' => 'kegiatan', 'description' => 'Mahasiswa melaksanakan kegiatan pengabdian berbasis keahlian terapan bersama masyarakat.', 'event_date' => '2026-09-20', 'is_published' => true],
            ['title' => 'Partisipasi Lomba Keterampilan Siswa dan Mahasiswa', 'slug' => 'partisipasi-lomba-keterampilan-mahasiswa', 'type' => 'prestasi', 'description' => 'Perwakilan mahasiswa mengikuti lomba keterampilan untuk menguji kompetensi praktik.', 'event_date' => '2026-08-05', 'is_published' => true],
        ];

        foreach ($items as $item) {
            StudentAchievement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['user_id' => $adminId]
            );
        }
    }
}
