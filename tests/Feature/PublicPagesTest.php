<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_renders_public_sections_and_navigation(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Politeknik Negeri Banjarmasin');
        $response->assertSee('Sambutan Pimpinan');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Testimoni');
        $response->assertSee(route('profile'), false);
        $response->assertSee(route('study-programs'), false);
        $response->assertSee(route('facilities'), false);
        $response->assertSee(route('news.index'), false);
    }

    public function test_profile_page_renders_history_vision_and_mission(): void
    {
        $response = $this->get(route('profile'));

        $response->assertStatus(200);
        $response->assertSee('Profil Kampus');
        $response->assertSee('Sejarah Politeknik Negeri Banjarmasin');
        $response->assertSee('Visi Institusi');
        $response->assertSee('Misi Institusi');
    }

    public function test_study_programs_page_renders_departments_and_programs(): void
    {
        $response = $this->get(route('study-programs'));

        $response->assertStatus(200);
        $response->assertSee('Program Studi');
        $response->assertSee('PRODI-01 [Placeholder]');
    }

    public function test_facilities_page_renders_campus_facilities(): void
    {
        $response = $this->get(route('facilities'));

        $response->assertStatus(200);
        $response->assertSee('Fasilitas Kampus');
        $response->assertSee('Gedung Kuliah Terpadu');
    }

    public function test_news_index_supports_pagination_and_search(): void
    {
        $pageOne = $this->get(route('news.index'));
        $pageOne->assertStatus(200);
        $pageOne->assertSee('Halaman 1 dari 2');

        $pageTwo = $this->get(route('news.index', ['page' => 2]));
        $pageTwo->assertStatus(200);
        $pageTwo->assertSee('Halaman 2 dari 2');

        $searchResult = $this->get(route('news.index', ['q' => 'Laboratorium']));
        $searchResult->assertStatus(200);
        $searchResult->assertSee('Pembaruan Sarana Praktikum dan Laboratorium Vokasi Kampus');

        $emptyResult = $this->get(route('news.index', ['q' => 'katakuncitidakditemukan123']));
        $emptyResult->assertStatus(200);
        $emptyResult->assertSee('Berita Tidak Ditemukan');
    }

    public function test_news_detail_page_renders_article_and_returns_404_for_unknown_slug(): void
    {
        $slug = 'pembukaan-semester-baru-politeknik-negeri-banjarmasin-contoh';

        $response = $this->get(route('news.show', $slug));
        $response->assertStatus(200);
        $response->assertSee('Persiapan Kegiatan Perkuliahan Semester Baru di Lingkungan Poliban');
        $response->assertSee('Kembali ke Daftar Berita');

        $notFound = $this->get(route('news.show', 'slug-tidak-ditemukan'));
        $notFound->assertStatus(404);
    }
}
