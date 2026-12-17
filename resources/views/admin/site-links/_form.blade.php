@php($p = $siteLink ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div><label class="block text-label-md mb-1.5">Label *</label><input name="label" value="{{ old('label',$p->label ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Group</label><input name="group" value="{{ old('group',$p->group ?? 'sistem-informasi') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div class="md:col-span-2"><label class="block text-label-md mb-1.5">URL *</label><input name="url" value="{{ old('url',$p->url ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md" placeholder="https://..."></div>
<div><label class="block text-label-md mb-1.5">Urutan</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order',$p->sort_order ?? 0) }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div class="flex items-center gap-2 pt-7"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) id="is_active"><label for="is_active" class="text-body-md">Aktif</label></div>
</div>
