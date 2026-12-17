@php($p = $facility ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div><label class="block text-label-md mb-1.5">Nama Fasilitas *</label><input name="name" value="{{ old('name',$p->name ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Slug (opsional)</label><input name="slug" value="{{ old('slug',$p->slug ?? '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Kategori</label><input name="category" value="{{ old('category',$p->category ?? '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Lokasi</label><input name="location" value="{{ old('location',$p->location ?? '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div class="md:col-span-2"><label class="block text-label-md mb-1.5">Deskripsi</label><textarea name="description" rows="4" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">{{ old('description',$p->description ?? '') }}</textarea></div>
<div><label class="block text-label-md mb-1.5">Urutan</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order',$p->sort_order ?? 0) }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Gambar</label><input type="file" name="image" accept="image/*" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md bg-surface-container-lowest">@if(!empty($p?->image_path))<label class="mt-2 inline-flex items-center gap-2 text-body-sm"><input type="checkbox" name="remove_image" value="1"> Hapus gambar</label>@endif</div>
<div class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) id="is_active"><label for="is_active" class="text-body-md">Aktif</label></div>
</div>
