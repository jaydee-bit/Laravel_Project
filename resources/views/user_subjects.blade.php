@extends('layouts.main')
@section('title', 'User Subjects')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Enrolled Subjects</span>
    </h1>
    <div class="actions">
        <a href="{{ route('add_user_subject', ['id' => $id]) }}" class="btn btn-primary">+ Enroll Subject</a>
        <a href="{{ route('home') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-header-label">Subjects</span>
        <span class="card-header-count">{{ count($subjects) }} enrolled</span>
    </div>

    @if(count($subjects) === 0)
        <div class="empty-state">
            <div class="empty-icon">◌</div>
            <p>No subjects enrolled yet.
                <a href="{{ route('add_user_subject', ['id' => $id]) }}">Enroll now?</a>
            </p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $sub)
                <tr>
                    <td class="td-name">{{ $sub->name }}</td>
                    <td>
                        <span class="badge badge-day">{{ strtoupper($sub->day) }}</span>
                    </td>
                    <td class="td-mono" style="color:var(--text)">{{ $sub->time }}</td>
                    <td class="td-muted">{{ $sub->room }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
