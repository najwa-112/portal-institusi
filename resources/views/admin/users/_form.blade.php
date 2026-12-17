@php($p = $user ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div><label class="block text-label-md mb-1.5">Nama *</label><input name="name" value="{{ old('name',$p->name ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Email *</label><input type="email" name="email" value="{{ old('email',$p->email ?? '') }}" required class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"></div>
<div><label class="block text-label-md mb-1.5">Role *</label><select name="role" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md"><option value="admin" @selected(old('role',$p->role ?? '')==='admin')>Admin</option><option value="editor" @selected(old('role',$p->role ?? '')==='editor')>Editor</option></select></div>
<div class="flex items-center gap-2 pt-7"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$p->is_active ?? true)) id="is_active"><label for="is_active" class="text-body-md">Akun aktif</label></div>
<div><label class="block text-label-md mb-1.5">Password {{ $p ? '(kosongkan jika tidak diubah)' : '*' }}</label><input type="password" name="password" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md" {{ $p ? '' : 'required' }} autocomplete="new-password"></div>
<div><label class="block text-label-md mb-1.5">Konfirmasi Password</label><input type="password" name="password_confirmation" class="w-full rounded-[8px] border border-outline-variant px-3.5 py-2.5 text-body-md" {{ $p ? '' : 'required' }} autocomplete="new-password"></div>
</div>
<p class="text-body-sm text-on-surface-variant">Password tidak pernah ditampilkan. Isi password hanya untuk membuat/mengganti password.</p>
