<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudentAchievement;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_post_with_upload_search_pagination_and_validation(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $image = UploadedFile::fake()->create('berita.jpg', 100, 'image/jpeg');
        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Berita Pertama',
            'slug' => '',
            'type' => 'berita',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan',
            'body' => 'Isi berita',
            'status' => 'published',
            'published_at' => now()->toDateTimeString(),
            'image' => $image,
        ]);
        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::query()->firstOrFail();
        $this->assertSame('berita-pertama', $post->slug);
        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);

        // unique slug handling: same slug is auto-made unique
        $dup = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Berita Lain',
            'slug' => 'berita-pertama',
            'type' => 'berita',
            'status' => 'draft',
        ]);
        $dup->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['slug' => 'berita-pertama-2']);

        // validation
        $invalid = $this->actingAs($admin)->post(route('admin.posts.store'), ['title' => '']);
        $invalid->assertSessionHasErrors(['title', 'type', 'status']);

        // update + replace image deletes old only after success
        $oldPath = $post->image_path;
        $newImage = UploadedFile::fake()->create('baru.jpg', 100, 'image/jpeg');
        $update = $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => 'Berita Pertama Diubah',
            'slug' => 'berita-pertama',
            'type' => 'berita',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan',
            'body' => 'Isi berita',
            'status' => 'published',
            'published_at' => now()->toDateTimeString(),
            'image' => $newImage,
        ]);
        $update->assertRedirect(route('admin.posts.index'));
        $post->refresh();
        $this->assertNotSame($oldPath, $post->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($post->image_path);

        // search (whereLike)
        Post::factory()->count(2)->create(['user_id' => $admin->id, 'title' => 'Lainnya', 'slug' => fn () => fake()->unique()->slug(), 'type' => 'pengumuman', 'status' => 'published']);
        $search = $this->actingAs($admin)->get(route('admin.posts.index', ['q' => 'Diubah']));
        $search->assertOk();
        $search->assertSee('Berita Pertama Diubah');
        $search->assertDontSee('Lainnya');

        // pagination
        Post::factory()->count(12)->create(['user_id' => $admin->id, 'type' => 'berita', 'status' => 'draft']);
        $index = $this->actingAs($admin)->get(route('admin.posts.index'));
        $index->assertOk();
        $index->assertViewHas('posts', fn ($p) => $p->count() === 10);

        // delete removes file
        $pathToDelete = $post->image_path;
        $delete = $this->actingAs($admin)->delete(route('admin.posts.destroy', $post));
        $delete->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($pathToDelete);
    }

    public function test_editor_can_manage_posts_but_gets_403_for_other_admin_modules(): void
    {
        $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create(['user_id' => $admin->id, 'type' => 'berita', 'status' => 'published']);

        $this->actingAs($editor)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.posts.create'))->assertOk();
        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Post Editor', 'slug' => '', 'type' => 'pengumuman', 'status' => 'draft',
        ])->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['title' => 'Post Editor']);

        $this->actingAs($editor)->get(route('admin.posts.edit', $post))->assertOk();
        $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'title' => 'Diedit Editor', 'slug' => $post->slug, 'type' => 'berita', 'status' => 'published',
        ])->assertRedirect(route('admin.posts.index'));

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.pages.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.hero-slides.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.testimonials.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.site-links.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.student-achievements.index'))->assertForbidden();
    }

    public function test_admin_can_crud_users_without_exposing_password(): void
    {
        $admin = User::factory()->admin()->create();

        $store = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru', 'email' => 'editorbaru@example.com', 'role' => 'editor', 'is_active' => '1',
            'password' => 'Password123!', 'password_confirmation' => 'Password123!',
        ]);
        $store->assertRedirect(route('admin.users.index'));
        $created = User::query()->where('email', 'editorbaru@example.com')->firstOrFail();
        $this->assertNotSame('Password123!', $created->password);

        $index = $this->actingAs($admin)->get(route('admin.users.index'));
        $index->assertOk();
        $index->assertDontSee('Password123!');
        $index->assertDontSee($created->password);

        $update = $this->actingAs($admin)->put(route('admin.users.update', $created), [
            'name' => 'Editor Diubah', 'email' => 'editorbaru@example.com', 'role' => 'editor', 'is_active' => '1',
            'password' => '', 'password_confirmation' => '',
        ]);
        $update->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $created->id, 'name' => 'Editor Diubah']);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertStatus(403);
    }

    public function test_admin_can_crud_other_modules(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $img = fn ($name) => UploadedFile::fake()->create($name, 100, 'image/jpeg');

        $this->actingAs($admin)->post(route('admin.pages.store'), ['title' => 'Sejarah', 'slug' => '', 'section' => 'profil', 'content' => 'Isi', 'is_published' => '1', 'image' => $img('p.jpg')])->assertRedirect(route('admin.pages.index'));
        $page = Page::query()->firstOrFail();
        $this->assertSame('sejarah', $page->slug);
        Storage::disk('public')->assertExists($page->image_path);
        $this->actingAs($admin)->put(route('admin.pages.update', $page), ['title' => 'Sejarah U', 'slug' => 'sejarah', 'section' => 'profil', 'content' => 'Isi2', 'is_published' => '1'])->assertRedirect(route('admin.pages.index'));
        $this->actingAs($admin)->delete(route('admin.pages.destroy', $page))->assertRedirect(route('admin.pages.index'));

        $this->actingAs($admin)->post(route('admin.study-programs.store'), ['name' => 'TI', 'slug' => '', 'department' => 'Elektro', 'level' => 'D3', 'sort_order' => 1, 'is_active' => '1', 'image' => $img('sp.jpg')])->assertRedirect(route('admin.study-programs.index'));
        $sp = StudyProgram::query()->firstOrFail();
        $this->assertSame('ti', $sp->slug);
        $this->actingAs($admin)->get(route('admin.study-programs.index', ['q' => 'Elektro']))->assertOk()->assertSee('TI');
        $this->actingAs($admin)->put(route('admin.study-programs.update', $sp), ['name' => 'TI U', 'slug' => 'ti', 'department' => 'Elektro', 'level' => 'D3', 'sort_order' => 1, 'is_active' => '1'])->assertRedirect(route('admin.study-programs.index'));
        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $sp))->assertRedirect(route('admin.study-programs.index'));

        $this->actingAs($admin)->post(route('admin.facilities.store'), ['name' => 'Lab', 'slug' => '', 'category' => 'Lab', 'location' => 'Gedung A', 'sort_order' => 0, 'is_active' => '1', 'image' => $img('f.jpg')])->assertRedirect(route('admin.facilities.index'));
        $fac = Facility::query()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.facilities.update', $fac), ['name' => 'Lab U', 'slug' => 'lab', 'category' => 'Lab', 'location' => 'Gedung A', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.facilities.index'));
        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $fac))->assertRedirect(route('admin.facilities.index'));

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), ['title' => 'Slide', 'badge' => 'B', 'sort_order' => 0, 'is_active' => '1', 'image' => $img('h.jpg')])->assertRedirect(route('admin.hero-slides.index'));
        $hero = HeroSlide::query()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.hero-slides.update', $hero), ['title' => 'Slide U', 'badge' => 'B', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.hero-slides.index'));
        $this->actingAs($admin)->delete(route('admin.hero-slides.destroy', $hero))->assertRedirect(route('admin.hero-slides.index'));

        $this->actingAs($admin)->post(route('admin.testimonials.store'), ['name' => 'Tokoh', 'role' => 'Alumni', 'quote' => 'Bagus', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.testimonials.index'));
        $testi = Testimonial::query()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.testimonials.update', $testi), ['name' => 'Tokoh U', 'role' => 'Alumni', 'quote' => 'Bagus', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.testimonials.index'));
        $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $testi))->assertRedirect(route('admin.testimonials.index'));

        $this->actingAs($admin)->post(route('admin.site-links.store'), ['label' => 'SIAKAD', 'url' => 'https://contoh.test', 'group' => 'sistem-informasi', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.site-links.index'));
        $link = SiteLink::query()->firstOrFail();
        $this->actingAs($admin)->get(route('admin.site-links.index', ['q' => 'SIAKAD']))->assertOk()->assertSee('SIAKAD');
        $this->actingAs($admin)->put(route('admin.site-links.update', $link), ['label' => 'SIAKAD U', 'url' => 'https://contoh.test', 'group' => 'sistem-informasi', 'sort_order' => 0, 'is_active' => '1'])->assertRedirect(route('admin.site-links.index'));
        $this->actingAs($admin)->delete(route('admin.site-links.destroy', $link))->assertRedirect(route('admin.site-links.index'));

        $this->actingAs($admin)->post(route('admin.student-achievements.store'), ['title' => 'Juara', 'slug' => '', 'type' => 'prestasi', 'description' => 'Desk', 'event_date' => now()->toDateString(), 'is_published' => '1', 'image' => $img('sa.jpg')])->assertRedirect(route('admin.student-achievements.index'));
        $sa = StudentAchievement::query()->firstOrFail();
        $this->assertSame('juara', $sa->slug);
        $this->actingAs($admin)->put(route('admin.student-achievements.update', $sa), ['title' => 'Juara U', 'slug' => 'juara', 'type' => 'prestasi', 'description' => 'Desk', 'event_date' => now()->toDateString(), 'is_published' => '1'])->assertRedirect(route('admin.student-achievements.index'));
        $this->actingAs($admin)->delete(route('admin.student-achievements.destroy', $sa))->assertRedirect(route('admin.student-achievements.index'));
    }
}
