<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLink\StoreSiteLinkRequest;
use App\Http\Requests\Admin\SiteLink\UpdateSiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);
        $search = trim((string) $request->query('q', ''));
        $siteLinks = SiteLink::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($i) => $i->whereLike('label', "%{$search}%")->orWhereLike('url', "%{$search}%")->orWhereLike('group', "%{$search}%")))
            ->orderBy('group')->orderBy('sort_order')->orderBy('id')
            ->paginate(10)->withQueryString();
        return view('admin.site-links.index', compact('siteLinks', 'search'));
    }
    public function create(): View { Gate::authorize('create', SiteLink::class); return view('admin.site-links.create'); }
    public function store(StoreSiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated(); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        DB::transaction(fn () => SiteLink::query()->create($data));
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil ditambahkan.');
    }
    public function edit(SiteLink $siteLink): View { Gate::authorize('update', $siteLink); return view('admin.site-links.edit', compact('siteLink')); }
    public function update(UpdateSiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated(); $data['is_active'] = (bool) ($data['is_active'] ?? false); $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        DB::transaction(fn () => $siteLink->update($data));
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil diperbarui.');
    }
    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('delete', $siteLink); DB::transaction(fn () => $siteLink->delete());
        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil dihapus.');
    }
}
