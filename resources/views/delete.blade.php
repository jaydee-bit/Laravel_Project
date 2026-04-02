@extends('layouts.main')
@section('title', 'Delete User')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Delete User</span>
    </h1>
    <a href="{{ route('home') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="confirm-card">
    <div class="confirm-card-header">⚠ Confirm Deletion</div>
    <div class="confirm-card-body">

        <div class="user-info-block">
            <div class="user-info-row">
                <span class="user-info-key">ID</span>
                <span class="user-info-val td-mono" style="color:var(--muted)">{{ $user->id }}</span>
            </div>
            <div class="user-info-row">
                <span class="user-info-key">Name</span>
                <span class="user-info-val" style="font-weight:600">{{ $user->name }}</span>
            </div>
            <div class="user-info-row">
                <span class="user-info-key">Email</span>
                <span class="user-info-val" style="color:var(--muted)">{{ $user->email }}</span>
            </div>
            <div class="user-info-row">
                <span class="user-info-key">Role</span>
                <span class="badge badge-{{ $user->role }}">{{ $user->role }}</span>
            </div>
        </div>

        <p class="confirm-warning">
            This action is <strong style="color:var(--red)">permanent</strong> and cannot be undone.
            All subject enrollments for this user will also be removed.
        </p>

        <form method="POST" action="{{ route('destroy_user') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $user->id }}">
            <div class="actions">
                <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-danger">Yes, Delete User</button>
            </div>
        </form>

    </div>
</div>

@endsection
