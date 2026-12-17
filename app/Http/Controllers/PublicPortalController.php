<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class PublicPortalController extends Controller
{
    public function home(): BladeView
    {
        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'badge' => $slide->badge ?: 'Portal Poliban',
                'title' => $slide->title,
                'subtitle' => $slide->subtitle ?? '',
                'cta_label' => $slide->cta_label ?: 'Selengkapnya',
                'cta_url' => $slide->cta_url ?: route('profile'),
                'secondary_label' => $slide->secondary_label ?: 'Berita Kampus',
                'secondary_url' => $slide->secondary_url ?: route('news.index'),
                'image_url' => $this->imageUrl($slide->image_path),
            ]);

        $leaderPage = Page::query()->where('slug', 'sambutan-pimpinan')->where('is_published', true)->first();
        $leaderGreeting = [
            'badge' => 'Sambutan Pimpinan',
            'name' => data_get($leaderPage?->meta, 'name', 'Pimpinan Politeknik Negeri Banjarmasin'),
            'role' => data_get($leaderPage?->meta, 'role', 'Politeknik Negeri Banjarmasin'),
            'quote' => Str::limit((string) ($leaderPage?->content ?? 'Selamat datang di Portal Institusi Politeknik Negeri Banjarmasin.'), 220),
            'message' => (string) ($leaderPage?->content ?? 'Selamat datang di Portal Institusi Politeknik Negeri Banjarmasin.'),
            'photo_label' => 'Foto Pimpinan Kampus',
            'image_url' => $this->imageUrl($leaderPage?->image_path),
        ];

        $latestNews = $this->publishedPostsQuery()
            ->where('type', 'berita')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->mapPostCard($post));

        $announcements = $this->publishedPostsQuery()
            ->where('type', 'pengumuman')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->mapPostCard($post));

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Testimonial $item) => [
                'name' => $item->name,
                'role' => $item->role ?? '',
                'quote' => $item->quote,
                'image_url' => $this->imageUrl($item->image_path),
            ]);

        return view('pages.home', [
            'heroSlides' => $heroSlides,
            'leaderGreeting' => $leaderGreeting,
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'testimonials' => $testimonials,
        ]);
    }

    public function profile(): BladeView
    {
        $history = Page::query()->where('slug', 'sejarah')->where('is_published', true)->first();
        $visionMission = Page::query()->where('slug', 'visi-misi')->where('is_published', true)->first();

        $missionItems = data_get($visionMission?->meta, 'missions', []);
        if (! is_array($missionItems)) {
            $missionItems = [];
        }

        $historyParagraphs = preg_split('/\R{2,}/u', trim((string) ($history?->content ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return view('pages.profile', [
            'profile' => [
                'institution_name' => 'Politeknik Negeri Banjarmasin',
                'short_name' => 'Poliban',
                'history_title' => $history?->title ?? 'Sejarah Politeknik Negeri Banjarmasin',
                'history_paragraphs' => $historyParagraphs,
                'vision_title' => 'Visi',
                'vision_text' => (string) (data_get($visionMission?->meta, 'vision') ?: ($visionMission?->content ?? '')),
                'mission_title' => 'Misi',
                'mission_items' => array_values($missionItems),
                'image_url' => $this->imageUrl($history?->image_path),
            ],
        ]);
    }

    public function studyPrograms(): BladeView
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('department')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $departments = $programs->groupBy('department')->map(function ($items, $department) {
            return [
                'department' => $department,
                'description' => (string) ($items->first()->department_description ?? ''),
                'programs' => $items->map(fn (StudyProgram $program) => [
                    'code' => $program->code ?: '-',
                    'name' => $program->name,
                    'level' => $program->level ?? '-',
                    'accreditation' => $program->accreditation ? 'Akreditasi '.$program->accreditation : 'Akreditasi -',
                    'summary' => $program->description ?? '',
                ])->values()->all(),
            ];
        })->values()->all();

        return view('pages.study-programs', [
            'departments' => $departments,
        ]);
    }

    public function facilities(): BladeView
    {
        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Facility $facility) => [
                'category' => $facility->category ?? 'Fasilitas',
                'name' => $facility->name,
                'location' => $facility->location ?? 'Kampus Poliban',
                'description' => $facility->description ?? '',
                'visual_label' => $facility->name,
                'image_url' => $this->imageUrl($facility->image_path),
            ]);

        return view('pages.facilities', [
            'facilities' => $facilities,
        ]);
    }

    public function newsIndex(Request $request): BladeView
    {
        $search = trim((string) $request->query('q', ''));

        $posts = $this->publishedPostsQuery()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('category', "%{$search}%")
                        ->orWhereLike('type', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%")
                        ->orWhereLike('body', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        $posts->setCollection($posts->getCollection()->map(fn (Post $post) => $this->mapPostCard($post)));

        return view('pages.news.index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    public function newsShow(string $slug): BladeView
    {
        $post = $this->publishedPostsQuery()->where('slug', $slug)->firstOrFail();

        $relatedPosts = $this->publishedPostsQuery()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn (Post $item) => $this->mapPostCard($item));

        $paragraphs = preg_split('/\R{2,}/u', trim((string) ($post->body ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return view('pages.news.show', [
            'post' => [
                'slug' => $post->slug,
                'type' => $post->type === 'pengumuman' ? 'Pengumuman' : 'Berita',
                'category' => $post->category ?: ($post->type === 'pengumuman' ? 'Pengumuman' : 'Berita'),
                'title' => $post->title,
                'published_at' => $post->published_at?->locale('id')->translatedFormat('d F Y') ?? '-',
                'author' => $post->user?->name ?? 'Portal Poliban',
                'summary' => $post->excerpt ?? '',
                'visual_label' => $post->title,
                'content' => $paragraphs,
                'image_url' => $this->imageUrl($post->image_path),
            ],
            'relatedPosts' => $relatedPosts,
        ]);
    }

    private function publishedPostsQuery()
    {
        return Post::query()
            ->with('user:id,name')
            ->where('status', 'published')
            ->whereNotNull('published_at');
    }

    private function mapPostCard(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'type' => $post->type === 'pengumuman' ? 'Pengumuman' : 'Berita',
            'category' => $post->category ?: ($post->type === 'pengumuman' ? 'Pengumuman' : 'Berita'),
            'title' => $post->title,
            'published_at' => $post->published_at?->locale('id')->translatedFormat('d F Y') ?? '-',
            'author' => $post->user?->name ?? 'Portal Poliban',
            'summary' => $post->excerpt ?? Str::limit(strip_tags((string) $post->body), 140),
            'visual_label' => $post->title,
            'image_url' => $this->imageUrl($post->image_path),
        ];
    }

    private function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $disk = (string) config('filesystems.default', 'public');
        $storage = Storage::disk($disk);

        // S3/Supabase: prefer configured disk URL (AWS_URL) when available.
        if (method_exists($storage, 'url')) {
            $url = $storage->url($path);

            // Some local setups may return a relative path; fall back to /storage.
            if (filter_var($url, FILTER_VALIDATE_URL)) {
                return $url;
            }
        }

        return Storage::disk('public')->url($path);
    }

    public function shareFooter(): void
    {
        // kept for compatibility; footer is composed via view composer below in constructor-like usage.
    }
}
