<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as BladeView;

class PublicPortalController extends Controller
{
    public function __construct()
    {
        View::share('portalFooter', $this->getFooterData());
    }

    /**
     * Menampilkan halaman beranda publik.
     */
    public function home(): BladeView
    {
        $posts = $this->getPostsData();

        $latestNews = $posts
            ->where('type', 'Berita')
            ->take(3)
            ->values();

        $announcements = $posts
            ->where('type', 'Pengumuman')
            ->take(3)
            ->values();

        return view('pages.home', [
            'heroSlides' => $this->getHeroSlidesData(),
            'leaderGreeting' => $this->getLeaderGreetingData(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'testimonials' => $this->getTestimonialsData(),
        ]);
    }

    /**
     * Menampilkan halaman profil kampus (sejarah, visi, dan misi).
     */
    public function profile(): BladeView
    {
        return view('pages.profile', [
            'profile' => $this->getProfileData(),
        ]);
    }

    /**
     * Menampilkan halaman informasi program studi dan jurusan.
     */
    public function studyPrograms(): BladeView
    {
        return view('pages.study-programs', [
            'departments' => $this->getStudyProgramsData(),
        ]);
    }

    /**
     * Menampilkan halaman informasi fasilitas dan sarana prasarana kampus.
     */
    public function facilities(): BladeView
    {
        return view('pages.facilities', [
            'facilities' => $this->getFacilitiesData(),
        ]);
    }

    /**
     * Menampilkan daftar berita dengan fitur pencarian dan paginasi.
     */
    public function newsIndex(Request $request): BladeView
    {
        $search = trim((string) $request->query('q', ''));
        $posts = $this->getPostsData();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $posts = $posts->filter(function (array $post) use ($needle): bool {
                $haystack = mb_strtolower(implode(' ', [
                    $post['title'],
                    $post['category'],
                    $post['type'],
                    $post['summary'],
                    implode(' ', $post['content']),
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        $perPage = 6;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $posts->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $currentItems,
            $posts->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('pages.news.index', [
            'posts' => $paginator,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan halaman detail berita berdasarkan slug unik.
     */
    public function newsShow(string $slug): BladeView
    {
        $posts = $this->getPostsData();
        $post = $posts->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $relatedPosts = $posts
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        return view('pages.news.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Data contoh hero slider untuk beranda.
     *
     * @return array<int, array<string, string>>
     */
    private function getHeroSlidesData(): array
    {
        return [
            [
                'badge' => 'Data Contoh • Portal Resmi',
                'title' => 'Portal Institusi Politeknik Negeri Banjarmasin',
                'subtitle' => '[Data Contoh] Pusat informasi resmi kampus bagi calon mahasiswa, mahasiswa, orang tua, dan masyarakat umum mengenai pendidikan vokasi di Politeknik Negeri Banjarmasin.',
                'cta_label' => 'Jelajahi Profil Kampus',
                'cta_route' => 'profile',
                'secondary_label' => 'Lihat Program Studi',
                'secondary_route' => 'study-programs',
            ],
            [
                'badge' => 'Data Contoh • Akademik Vokasi',
                'title' => 'Pendidikan Vokasi Terapan dan Berdaya Saing',
                'subtitle' => '[Placeholder] Informasi jurusan, program studi terapan, serta sarana prasarana pembelajaran praktik yang disiapkan untuk mendukung kompetensi mahasiswa.',
                'cta_label' => 'Daftar Program Studi',
                'cta_route' => 'study-programs',
                'secondary_label' => 'Fasilitas Kampus',
                'secondary_route' => 'facilities',
            ],
            [
                'badge' => 'Data Contoh • Informasi Kampus',
                'title' => 'Berita Terkini dan Pengumuman Akademik',
                'subtitle' => '[Data Contoh] Ikuti perkembangan informasi kegiatan akademik, nonakademik, serta pengumuman terbaru di lingkungan Politeknik Negeri Banjarmasin.',
                'cta_label' => 'Baca Berita Kampus',
                'cta_route' => 'news.index',
                'secondary_label' => 'Profil Institusi',
                'secondary_route' => 'profile',
            ],
        ];
    }

    /**
     * Data contoh sambutan pimpinan.
     *
     * @return array<string, string>
     */
    private function getLeaderGreetingData(): array
    {
        return [
            'badge' => 'Data Contoh • Sambutan Pimpinan',
            'name' => '[Nama Pimpinan Kampus — Placeholder]',
            'role' => 'Direktur Politeknik Negeri Banjarmasin [Placeholder Jabatan]',
            'quote' => '“[Data Contoh] Melalui portal informasi ini, kami berkomitmen menghadirkan keterbukaan informasi akademik dan layanan kampus yang mudah diakses oleh seluruh masyarakat.”',
            'message' => '[Data Contoh / Placeholder] Selamat datang di Portal Institusi Politeknik Negeri Banjarmasin. Konten sambutan pimpinan ini disiapkan sebagai placeholder tampilan depan hingga data resmi pimpinan diinput melalui pengelolaan konten.',
            'photo_label' => 'Placeholder Foto Pimpinan',
        ];
    }

    /**
     * Data contoh berita dan pengumuman kampus.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function getPostsData(): Collection
    {
        return collect([
            [
                'slug' => 'pembukaan-semester-baru-politeknik-negeri-banjarmasin-contoh',
                'type' => 'Berita',
                'category' => 'Akademik',
                'title' => '[Data Contoh] Persiapan Kegiatan Perkuliahan Semester Baru di Lingkungan Poliban',
                'published_at' => '16 Desember 2026',
                'author' => '[Tim Humas Poliban — Data Contoh]',
                'summary' => '[Data Contoh] Ringkasan persiapan jadwal perkuliahan, kesiapan laboratorium praktik, dan layanan informasi akademik bagi mahasiswa.',
                'visual_label' => 'Placeholder Visual Berita Akademik',
                'content' => [
                    '[Data Contoh] Paragraf ini merupakan teks contoh untuk artikel berita pada Portal Institusi Politeknik Negeri Banjarmasin. Seluruh detail resmi mengenai tanggal, nama kegiatan, dan narasumber akan diperbarui menggunakan konten resmi kampus.',
                    '[Placeholder] Dalam rangka mendukung kelancaran kegiatan pembelajaran vokasi, unit akademik dan pengelola fasilitas menyiapkan jadwal perkuliahan teori maupun praktik bengkel/laboratorium secara terkoordinasi.',
                    '[Data Contoh] Mahasiswa serta calon mahasiswa dapat memantau pembaruan informasi akademik melalui halaman berita dan pengumuman resmi pada portal ini.',
                ],
            ],
            [
                'slug' => 'pengembangan-fasilitas-laboratorium-terpadu-contoh',
                'type' => 'Berita',
                'category' => 'Kampus',
                'title' => '[Data Contoh] Pembaruan Sarana Praktikum dan Laboratorium Vokasi Kampus',
                'published_at' => '12 Desember 2026',
                'author' => '[Unit Informasi — Data Contoh]',
                'summary' => '[Data Contoh] Gambaran peningkatan kenyamanan ruang praktikum dan perangkat pembelajaran terapan untuk menunjang kegiatan mahasiswa.',
                'visual_label' => 'Placeholder Visual Fasilitas Kampus',
                'content' => [
                    '[Data Contoh] Artikel ini disiapkan sebagai contoh tampilan berita pengembangan sarana dan prasarana kampus Politeknik Negeri Banjarmasin.',
                    '[Placeholder] Pembaruan ruang praktikum dan tata kelola fasilitas ditujukan agar mahasiswa memperoleh pengalaman praktik yang selaras dengan kebutuhan industri.',
                    '[Data Contoh] Informasi mengenai fasilitas yang tersedia juga dapat dilihat secara terstruktur pada halaman Fasilitas Kampus.',
                ],
            ],
            [
                'slug' => 'kegiatan-seminar-karier-vokasi-mahasiswa-contoh',
                'type' => 'Berita',
                'category' => 'Kemahasiswaan',
                'title' => '[Data Contoh] Pembekalan Kesiapan Karier dan Kolaborasi Industri Bagi Mahasiswa',
                'published_at' => '08 Desember 2026',
                'author' => '[Redaksi Portal — Data Contoh]',
                'summary' => '[Data Contoh] Rangkuman kegiatan pembekalan wawasan dunia kerja dan pengenalan kompetensi industri bagi mahasiswa tingkat akhir.',
                'visual_label' => 'Placeholder Visual Kegiatan Mahasiswa',
                'content' => [
                    '[Data Contoh] Berita kegiatan kemahasiswaan ini adalah contoh konten untuk menunjukkan tata letak daftar dan detail berita sesuai panduan desain.',
                    '[Placeholder] Kegiatan pembekalan karier memberikan gambaran mengenai etika profesional, kesiapan portofolio praktik, dan komunikasi di lingkungan kerja.',
                ],
            ],
            [
                'slug' => 'kolaborasi-program-studi-dan-mitra-industri-contoh',
                'type' => 'Berita',
                'category' => 'Kemitraan',
                'title' => '[Data Contoh] Penguatan Sinergi Kurikulum Terapan Bersama Mitra Dunia Usaha',
                'published_at' => '03 Desember 2026',
                'author' => '[Redaksi Portal — Data Contoh]',
                'summary' => '[Data Contoh] Contoh artikel mengenai penyelarasan materi pembelajaran vokasi dan program magang terstruktur bersama mitra.',
                'visual_label' => 'Placeholder Visual Kemitraan',
                'content' => [
                    '[Data Contoh] Konten ini merupakan placeholder artikel kemitraan pada portal institusi Politeknik Negeri Banjarmasin.',
                    '[Placeholder] Sinergi pendidikan vokasi dan mitra industri berperan penting dalam menjaga relevansi kompetensi lulusan.',
                ],
            ],
            [
                'slug' => 'lokakarya-literasi-digital-sivitas-akademika-contoh',
                'type' => 'Berita',
                'category' => 'Akademik',
                'title' => '[Data Contoh] Lokakarya Pemanfaatan Layanan Informasi Akademik Digital Kampus',
                'published_at' => '27 November 2026',
                'author' => '[Tim Portal — Data Contoh]',
                'summary' => '[Data Contoh] Contoh liputan kegiatan pengenalan pemanfaatan sistem informasi kampus bagi sivitas akademika.',
                'visual_label' => 'Placeholder Visual Lokakarya Digital',
                'content' => [
                    '[Data Contoh] Artikel ini digunakan untuk memverifikasi fungsi pencarian dan paginasi pada halaman Daftar Berita.',
                    '[Placeholder] Sosialisasi layanan informasi bertujuan memudahkan sivitas akademika mengakses jadwal, pengumuman, dan dokumentasi kampus.',
                ],
            ],
            [
                'slug' => 'kegiatan-pengabdian-masyarakat-vokasi-contoh',
                'type' => 'Berita',
                'category' => 'Pengabdian',
                'title' => '[Data Contoh] Program Pengabdian Kepada Masyarakat Berbasis Teknologi Terapan',
                'published_at' => '21 November 2026',
                'author' => '[Tim Portal — Data Contoh]',
                'summary' => '[Data Contoh] Contoh artikel kegiatan pengabdian dosen dan mahasiswa dalam penerapan solusi teknologi tepat guna.',
                'visual_label' => 'Placeholder Visual Pengabdian',
                'content' => [
                    '[Data Contoh] Paragraf contoh untuk artikel pengabdian masyarakat di lingkungan Politeknik Negeri Banjarmasin.',
                    '[Placeholder] Data resmi kegiatan pengabdian akan ditampilkan setelah konten terverifikasi tersedia.',
                ],
            ],
            [
                'slug' => 'pengumuman-jadwal-layanan-administrasi-akademik-contoh',
                'type' => 'Pengumuman',
                'category' => 'Pengumuman',
                'title' => '[Data Contoh] Pengumuman Jadwal Layanan Administrasi Akademik Kampus',
                'published_at' => '15 Desember 2026',
                'author' => '[Bagian Akademik — Placeholder]',
                'summary' => '[Placeholder] Pemberitahuan contoh mengenai jam operasional layanan informasi akademik dan kemahasiswaan.',
                'visual_label' => 'Placeholder Pengumuman Resmi',
                'content' => [
                    '[Placeholder] Pengumuman ini merupakan data contoh untuk menampilkan kartu pengumuman pada beranda dan daftar berita.',
                    '[Placeholder] Jam layanan, persyaratan berkas, serta kontak resmi akan disesuaikan dengan ketentuan resmi Politeknik Negeri Banjarmasin.',
                ],
            ],
            [
                'slug' => 'pengumuman-pemeliharaan-sistem-informasi-kampus-contoh',
                'type' => 'Pengumuman',
                'category' => 'Pengumuman',
                'title' => '[Data Contoh] Pemberitahuan Pemeliharaan Terjadwal Sistem Informasi Portal',
                'published_at' => '10 Desember 2026',
                'author' => '[Unit TI — Placeholder]',
                'summary' => '[Placeholder] Informasi contoh mengenai jadwal pemeliharaan berkala layanan daring dan portal informasi kampus.',
                'visual_label' => 'Placeholder Pengumuman Sistem',
                'content' => [
                    '[Placeholder] Pengumuman contoh untuk memastikan tautan detail pengumuman pada beranda berfungsi menuju halaman detail.',
                    '[Placeholder] Detail waktu pemeliharaan resmi akan diumumkan sesuai jadwal unit pengelola.',
                ],
            ],
            [
                'slug' => 'pengumuman-layanan-perpustakaan-kampus-contoh',
                'type' => 'Pengumuman',
                'category' => 'Pengumuman',
                'title' => '[Data Contoh] Informasi Layanan Akses Referensi dan Perpustakaan Kampus',
                'published_at' => '05 Desember 2026',
                'author' => '[Unit Perpustakaan — Placeholder]',
                'summary' => '[Placeholder] Informasi contoh terkait tata cara akses layanan perpustakaan dan ruang baca bagi mahasiswa aktif.',
                'visual_label' => 'Placeholder Pengumuman Perpustakaan',
                'content' => [
                    '[Placeholder] Dokumen ini merupakan pengumuman contoh untuk melengkapi tampilan section pengumuman dan halaman daftar berita.',
                    '[Placeholder] Informasi jam buka resmi dan katalog pustaka akan disesuaikan oleh pengelola konten kampus.',
                ],
            ],
        ]);
    }

    /**
     * Data contoh testimoni untuk beranda.
     *
     * @return array<int, array<string, string>>
     */
    private function getTestimonialsData(): array
    {
        return [
            [
                'name' => '[Nama Mahasiswa — Data Contoh]',
                'role' => 'Mahasiswa Aktif [Placeholder Program Studi]',
                'quote' => '“[Data Contoh] Pembelajaran praktik di bengkel dan laboratorium membantu saya memahami penerapan materi secara langsung sesuai kebutuhan lapangan.”',
            ],
            [
                'name' => '[Nama Alumni — Data Contoh]',
                'role' => 'Alumni Politeknik Negeri Banjarmasin [Placeholder]',
                'quote' => '“[Data Contoh] Pembiasaan disiplin vokasi dan proyek terapan selama kuliah menjadi bekal berharga saat memasuki dunia kerja.”',
            ],
            [
                'name' => '[Nama Mitra — Placeholder]',
                'role' => 'Perwakilan Mitra Industri [Data Contoh]',
                'quote' => '“[Placeholder] Lulusan pendidikan vokasi memiliki kesiapan teknis yang baik serta mampu beradaptasi dengan alur kerja industri.”',
            ],
        ];
    }

    /**
     * Data contoh profil kampus (sejarah, visi, dan misi).
     *
     * @return array<string, mixed>
     */
    private function getProfileData(): array
    {
        return [
            'institution_name' => 'Politeknik Negeri Banjarmasin',
            'short_name' => 'Poliban',
            'history_title' => 'Sejarah Politeknik Negeri Banjarmasin',
            'history_paragraphs' => [
                '[Placeholder Sejarah] Politeknik Negeri Banjarmasin (Poliban) merupakan institusi pendidikan tinggi vokasi yang berperan dalam menyelenggarakan pendidikan terapan guna menghasilkan sumber daya manusia yang kompeten dan siap kerja.',
                '[Data Contoh] Bagian ini disiapkan untuk memuat kronologi resmi pendirian, perkembangan jurusan, serta tonggak pencapaian institusi Politeknik Negeri Banjarmasin setelah teks resmi tersedia.',
                '[Placeholder] Seluruh informasi historis resmi seperti tanggal penetapan, nomor keputusan pendirian, dan profil pimpinan terdahulu akan diisi melalui dokumen resmi institusi agar tetap akurat.',
            ],
            'vision_title' => 'Visi',
            'vision_text' => '[Placeholder Visi Resmi] Menjadi institusi pendidikan tinggi vokasi yang unggul, berkarakter, dan berdaya saing melalui pengembangan ilmu terapan yang relevan dengan kebutuhan masyarakat dan dunia industri.',
            'mission_title' => 'Misi',
            'mission_items' => [
                '[Data Contoh] Menyelenggarakan pendidikan vokasi yang berkualitas dan berorientasi pada kompetensi praktik serta etika profesional.',
                '[Data Contoh] Melaksanakan penelitian terapan dan inovasi teknologi yang bermanfaat bagi pengembangan daerah dan industri.',
                '[Data Contoh] Menyelenggarakan pengabdian kepada masyarakat berbasis keahlian terapan sivitas akademika.',
                '[Placeholder] Memperluas tata kelola institusi yang transparan, akuntabel, serta kemitraan strategis dengan dunia usaha dan dunia industri.',
            ],
        ];
    }

    /**
     * Data contoh jurusan dan program studi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getStudyProgramsData(): array
    {
        return [
            [
                'department' => '[Data Contoh] Jurusan Teknik Sipil & Kebumian',
                'description' => '[Placeholder] Kelompok program studi vokasi yang berfokus pada perencanaan, pelaksanaan, dan pengawasan konstruksi serta rekayasa infrastruktur.',
                'programs' => [
                    [
                        'code' => 'PRODI-01 [Placeholder]',
                        'name' => '[Contoh] Program Studi Teknik Sipil',
                        'level' => 'Diploma / Sarjana Terapan [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Mempelajari dasar rekayasa struktur, manajemen konstruksi, dan praktik survei teknik.',
                    ],
                    [
                        'code' => 'PRODI-02 [Placeholder]',
                        'name' => '[Contoh] Program Studi Teknik Pertambangan / Infrastruktur',
                        'level' => 'Diploma [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Berfokus pada keterampilan teknis lapangan, keselamatan kerja, dan pengujian material.',
                    ],
                ],
            ],
            [
                'department' => '[Data Contoh] Jurusan Teknik Mesin & Elektro',
                'description' => '[Placeholder] Kelompok program studi vokasi di bidang rekayasa permesinan, kelistrikan, otomasi, dan teknologi informasi terapan.',
                'programs' => [
                    [
                        'code' => 'PRODI-03 [Placeholder]',
                        'name' => '[Contoh] Program Studi Teknik Mesin',
                        'level' => 'Diploma [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Mengembangkan kompetensi manufaktur, perawatan mesin industri, dan desain mekanik.',
                    ],
                    [
                        'code' => 'PRODI-04 [Placeholder]',
                        'name' => '[Contoh] Program Studi Teknik Elektro / Informatika',
                        'level' => 'Diploma / Sarjana Terapan [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Mencakup sistem tenaga listrik, kendali terapan, serta pengembangan perangkat lunak dan jaringan.',
                    ],
                ],
            ],
            [
                'department' => '[Data Contoh] Jurusan Akuntansi & Administrasi Bisnis',
                'description' => '[Placeholder] Kelompok program studi vokasi yang menyiapkan tenaga terampil di bidang akuntansi, keuangan, dan tata kelola administrasi bisnis.',
                'programs' => [
                    [
                        'code' => 'PRODI-05 [Placeholder]',
                        'name' => '[Contoh] Program Studi Akuntansi',
                        'level' => 'Diploma / Sarjana Terapan [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Mempelajari penyusunan laporan keuangan, perpajakan terapan, dan sistem informasi akuntansi.',
                    ],
                    [
                        'code' => 'PRODI-06 [Placeholder]',
                        'name' => '[Contoh] Program Studi Administrasi Bisnis',
                        'level' => 'Diploma / Sarjana Terapan [Placeholder]',
                        'accreditation' => 'Akreditasi [Placeholder]',
                        'summary' => '[Data Contoh] Berfokus pada operasional perkantoran modern, pemasaran, dan layanan bisnis terapan.',
                    ],
                ],
            ],
        ];
    }

    /**
     * Data contoh fasilitas dan sarana prasarana kampus.
     *
     * @return array<int, array<string, string>>
     */
    private function getFacilitiesData(): array
    {
        return [
            [
                'category' => 'Akademik • Data Contoh',
                'name' => '[Placeholder] Gedung Kuliah Terpadu',
                'location' => '[Lokasi Gedung — Placeholder]',
                'description' => '[Data Contoh] Ruang perkuliahan yang dirancang untuk mendukung pembelajaran tatap muka, diskusi kelompok, dan presentasi akademik.',
                'visual_label' => 'Placeholder Foto Gedung Kuliah',
            ],
            [
                'category' => 'Praktikum • Data Contoh',
                'name' => '[Placeholder] Laboratorium Komputer & Sistem Informasi',
                'location' => '[Lokasi Laboratorium — Placeholder]',
                'description' => '[Data Contoh] Sarana praktikum pemrograman, jaringan komputer, dan pengolahan data yang dilengkapi perangkat kerja praktik mahasiswa.',
                'visual_label' => 'Placeholder Foto Lab Komputer',
            ],
            [
                'category' => 'Praktikum • Data Contoh',
                'name' => '[Placeholder] Bengkel & Workshop Rekayasa',
                'location' => '[Area Bengkel Kampus — Placeholder]',
                'description' => '[Data Contoh] Fasilitas praktik keterampilan teknik, pengujian alat, dan proyek terapan mahasiswa dengan memperhatikan standar keselamatan kerja.',
                'visual_label' => 'Placeholder Foto Bengkel Teknik',
            ],
            [
                'category' => 'Penunjang • Data Contoh',
                'name' => '[Placeholder] Perpustakaan & Ruang Baca Kampus',
                'location' => '[Gedung Perpustakaan — Placeholder]',
                'description' => '[Data Contoh] Menyediakan koleksi buku referensi vokasi, ruang baca yang kondusif, dan akses katalog informasi akademik.',
                'visual_label' => 'Placeholder Foto Perpustakaan',
            ],
            [
                'category' => 'Layanan Kampus • Data Contoh',
                'name' => '[Placeholder] Aula Pertemuan & Pusat Kegiatan',
                'location' => '[Area Utama Kampus — Placeholder]',
                'description' => '[Data Contoh] Ruang serbaguna untuk pelaksanaan seminar akademik, pembekalan mahasiswa, dan kegiatan resmi institusi.',
                'visual_label' => 'Placeholder Foto Aula Kampus',
            ],
            [
                'category' => 'Layanan Kampus • Data Contoh',
                'name' => '[Placeholder] Sarana Olahraga & Layanan Mahasiswa',
                'location' => '[Lingkungan Kampus — Placeholder]',
                'description' => '[Data Contoh] Area penunjang aktivitas nonakademik mahasiswa, layanan administrasi terpadu, serta ruang istirahat sivitas akademika.',
                'visual_label' => 'Placeholder Foto Sarana Mahasiswa',
            ],
        ];
    }

    /**
     * Data contoh footer: alamat kampus dan tautan sistem informasi.
     *
     * @return array<string, mixed>
     */
    private function getFooterData(): array
    {
        return [
            'institution' => 'Politeknik Negeri Banjarmasin',
            'tagline' => 'Portal Informasi Resmi Institusi Pendidikan Tinggi Vokasi [Data Contoh Tampilan].',
            'address' => '[Alamat Resmi Kampus Politeknik Negeri Banjarmasin — Placeholder]',
            'phone' => '[Nomor Telepon Resmi — Placeholder]',
            'email' => '[email-resmi@placeholder.poliban.example]',
            'system_links' => [
                ['label' => 'SIAKAD (Placeholder Tautan)', 'url' => '#siakad-placeholder'],
                ['label' => 'PMB Online (Placeholder Tautan)', 'url' => '#pmb-placeholder'],
                ['label' => 'E-Learning (Placeholder Tautan)', 'url' => '#elearning-placeholder'],
                ['label' => 'Perpustakaan Digital (Placeholder Tautan)', 'url' => '#perpustakaan-placeholder'],
            ],
        ];
    }
}
