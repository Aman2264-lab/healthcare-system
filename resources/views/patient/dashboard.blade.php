@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">{{ __('Patient Dashboard - Your Health History') }}</div>

                <div class="card-body">
                    @forelse ($healthRecords as $record)
                        <div class="alert alert-secondary mb-3">
                            <p><strong>Record Date:</strong> {{ $record->created_at->format('F j, Y, g:i a') }}</p>
                            <p><strong>Doctor:</strong> Dr. {{ $record->doctor->name }}</p>
                            <hr>
                            <h6>Details:</h6>
                            <div>
                                {!! nl2br(e($record->details)) !!}
                            </div>
                            <hr>
                            <p class="text-muted small" style="word-wrap:break-word;">
                                <strong>Record Integrity Hash:</strong> {{ $record->record_hash }}
                            </p>
                        </div>
                    @empty
                        <div class="text-center">
                            <p>You have no health records yet.</p>
                            <p class="text-muted">When a doctor adds a record for you, it will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection