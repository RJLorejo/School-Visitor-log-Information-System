@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">{{ $visitor->full_name }}</h2>

            <a href="{{ route('visitors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Contact:</strong> {{ $visitor->contact_number }}</p>
                <p><strong>Email:</strong> {{ $visitor->email }}</p>
                <p><strong>Address:</strong> {{ $visitor->address }}</p>
                <p>
                    <strong>Total Visits:</strong>
                    <span class="badge badge-primary">{{ $totalVisits }}</span>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Visit History
            </div>

            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Purpose</th>
                            <th>Person to Visit</th>
                            <th>Department</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($visitor->visits as $visit)
                            <tr>
                                <td>{{ $visit->date_of_visit }}</td>
                                <td>{{ $visit->purpose }}</td>
                                <td>{{ $visit->person_to_visit }}</td>
                                <td>{{ $visit->department }}</td>
                                <td>{{ $visit->time_in }}</td>
                                <td>{{ $visit->time_out ?? '—' }}</td>
                                <td>{{ ucfirst($visit->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No visits found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
