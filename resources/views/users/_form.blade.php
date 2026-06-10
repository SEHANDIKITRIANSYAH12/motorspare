<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>
<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>
<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
    <input type="password" name="password" {{ isset($user) ? '' : 'required' }}
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>
<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
    <input type="password" name="password_confirmation"
           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
</div>
<div>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">Role</label>
    <select name="role" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
        <option value="staff" @selected(old('role', $user->role ?? '') === 'staff')>Staff</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
    </select>
    @error('role')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>
