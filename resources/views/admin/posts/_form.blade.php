@php($p = $post ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-label-md mb-1.5">Judul *</label>
        <input name="title" value="{{ old('title',$p->title ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Slug (opsional, otomatis dari judul)</label>
        <input name="slug" value="{{ old('slug',$p->slug ?? '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Kategori</label>
        <input name="category" value="{{ old('category',$p->category ?? '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Tipe *</label>
        <select name="type" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
            <option value="berita" @selected(old('type',$p->type ?? '')==='berita')>Berita</option>
            <option value="pengumuman" @selected(old('type',$p->type ?? '')==='pengumuman')>Pengumuman</option>
        </select>
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Status *</label>
        <select name="status" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
            <option value="draft" @selected(old('status',$p->status ?? 'draft')==='draft')>Draft</option>
            <option value="published" @selected(old('status',$p->status ?? '')==='published')>Published</option>
        </select>
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Tanggal Terbit</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($p->published_at) ? $p->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">
    </div>
    <div>
        <label class="block text-label-md mb-1.5">Gambar</label>
        <input type="file" name="image" accept="image/*" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md bg-surface-container-lowest">
        @if(!empty($p?->image_path))
            <p class="mt-2 text-body-sm text-on-surface-variant">Gambar saat ini tersimpan.</p>
            <label class="mt-2 inline-flex items-center gap-2 text-body-sm"><input type="checkbox" name="remove_image" value="1"> Hapus gambar</label>
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="block text-label-md mb-1.5">Ringkasan</label>
        <textarea name="excerpt" rows="3" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">{{ old('excerpt',$p->excerpt ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-label-md mb-1.5">Isi</label>
        <textarea name="body" rows="10" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md">{{ old('body',$p->body ?? '') }}</textarea>
    </div>
</div>
