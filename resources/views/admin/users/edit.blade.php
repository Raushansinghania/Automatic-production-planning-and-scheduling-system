@extends('layouts.app')
@section('title', 'Edit Access — ' . $user->name)
@section('page-title', 'Modify Access Control')
@section('page-subtitle', 'Update permissions and information for ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label">Full Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">New Password <span class="text-gray-600">(Leave blank to keep)</span></label>
                    <input type="password" name="password" placeholder="••••••••" class="form-input">
                </div>
                <div>
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" class="form-input">
                </div>
                <div>
                    <label class="form-label">System Role <span class="text-red-400">*</span></label>
                    <select name="role" class="form-select">
                        <option value="operator" {{ old('role',$user->role)==='operator'?'selected':'' }}>🔧 Operator</option>
                        <option value="manager" {{ old('role',$user->role)==='manager'?'selected':'' }}>📋 Manager</option>
                        <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>⚙️ Admin</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Account Status <span class="text-red-400">*</span></label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $user->is_active?'selected':'' }}>Enabled</option>
                        <option value="0" {{ !$user->is_active?'selected':'' }}>Disabled (No Access)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Department</label>
                    <input type="text" name="department" value="{{ old('department', $user->department) }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Update User Permissions</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
