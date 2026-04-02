@extends('layouts.main')
@section('title', 'Add User')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Add User</span>
    </h1>
    <a href="{{ route('home') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="card" style="max-width: 520px;">
    <div class="card-header">
        <span class="card-header-label">New user record</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('add_user') }}">
            @csrf
            <div class="form-grid">

                <div class="form-field">
                    <label for="name">Name</label>
                    <input
                        id="name" name="name" type="text"
                        class="form-control"
                        placeholder="e.g. Juan Dela Cruz"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input
                        id="email" name="email" type="email"
                        class="form-control"
                        placeholder="user@example.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="role">Role</label>
                    <div class="select-wrap">
                        <select id="role" name="role" class="form-select" required>
                            <option value="" disabled selected>— Select role —</option>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="faculty" {{ old('role') === 'faculty' ? 'selected' : '' }}>Faculty</option>
                        </select>
                    </div>
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input
                        id="password" name="password" type="password"
                        class="form-control"
                        placeholder="Minimum 6 characters"
                        required
                    >
                </div>

                <div class="form-actions">
                    <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection
