@extends('layouts.app')
@section('title', 'Register User')
@section('page-title', 'Add System User')
@section('page-subtitle', 'Provision access for a new employee or administrator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label" for="name">Full Name <span class="text-red-400">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" class="form-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="email">Email Address <span class="text-red-400">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="user@company.com" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="password">Password <span class="text-red-400">*</span></label>
                    <input id="password" type="password" name="password" placeholder="Min. 8 characters" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Confirm Password <span class="text-red-400">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Repeat password" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="role">Access Role <span class="text-red-400">*</span></label>
                    <select id="role" name="role" class="form-select">
                        <option value="operator" {{ old('role')==='operator'?'selected':'' }}>🔧 Operator (Restricted)</option>
                        <option value="manager" {{ old('role')==='manager'?'selected':'' }}>📋 Manager (Production)</option>
                        <option value="admin" {{ old('role')==='admin'?'selected':'' }}>⚙️ System Admin (Full)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="department">Department</label>
                    <input id="department" type="text" name="department" value="{{ old('department') }}" placeholder="e.g. Quality Control" class="form-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="form-input">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-800">
                <button type="submit" class="btn-primary">Register System User</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
