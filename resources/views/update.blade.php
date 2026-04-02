@extends('layouts.main')
@section('title', 'Edit User')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Edit User</span>
    </h1>
    <a href="{{ route('home') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="card" style="max-width: 520px;">
    <div class="card-header">
        <span class="card-header-label">Editing</span>
        <span style="font-size:.8rem; color:var(--text);">{{ $user->name }}</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('update_user') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $user->id }}">
            <div class="form-grid">

                <div class="form-field">
                    <label for="name">Name</label>
                    <input
                        id="name" name="name" type="text"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input
                        id="email" name="email" type="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="role">Role</label>
                    <div class="select-wrap">
                        <select id="role" name="role" class="form-select" required>
                            <option value="student" {{ $user->role === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="faculty" {{ $user->role === 'faculty' ? 'selected' : '' }}>Faculty</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection
