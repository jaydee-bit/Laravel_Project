@extends('layouts.main')
@section('title', 'Enroll Subject')

@section('content')

<div class="page-header">
    <h1>
        <span class="slash">// </span><span class="label">Available Subjects</span>
    </h1>
    <a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-header-label">Select a subject to enroll</span>
        <span class="card-header-count">{{ $subjects->count() }} available</span>
    </div>

    @if($subjects->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">✓</div>
            <p>All available subjects are already enrolled.</p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Room</th>
                    <th>Action</th>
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
                    <td>
                        <a class="btn btn-sm btn-primary"
                           href="{{ route('enroll_subject', ['user_id' => $user_id, 'subject_id' => $sub->id]) }}">
                            Enroll
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
