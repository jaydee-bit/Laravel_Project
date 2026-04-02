@extends('layouts.main')
@section('title', 'Users')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Users</span>
    </h1>
    <a href="{{ route('add') }}" class="btn btn-primary">+ Add User</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-header-label">All Records</span>
        <span class="card-header-count">{{ $users->count() }} total</span>
    </div>

    @if($users->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">◌</div>
            <p>No users yet. <a href="{{ route('add') }}">Add the first one?</a></p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="td-id">{{ $user->id }}</td>
                    <td class="td-name">{{ $user->name }}</td>
                    <td class="td-muted">{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role }}">{{ $user->role }}</span>
                    </td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-sm btn-primary"
                               href="{{ route('user_subjects', ['id' => $user->id]) }}">
                                Subjects
                            </a>
                            <a class="btn btn-sm btn-warning"
                               href="{{ route('edit_user', ['id' => $user->id]) }}">
                                Edit
                            </a>
                            <a class="btn btn-sm btn-danger"
                               href="{{ route('delete_user', ['id' => $user->id]) }}">
                                Delete
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
