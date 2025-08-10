@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <a href="{{ route('doctor.dashboard') }}" class="btn btn-outline-secondary mb-3">← Back to Dashboard</a>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header"><h4>Add New Health Record for: <strong>{{ $patient->name }}</strong></h4></div>
                <div class="card-body">
                    <!-- IMPORTANT: Added enctype for file uploads -->
                    <form action="{{ route('doctor.patient.records.store', $patient->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="details" class="form-label">Record Details (Symptoms, Diagnosis, etc.)</label>
                            <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="5" required>{{ old('details') }}</textarea>
                            @error('details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <!-- New File Input Field -->
                        <div class="mb-3">
                            <label for="report_file" class="form-label">Attach Medical Report (PDF, JPG, PNG)</label>
                            <input class="form-control @error('report_file') is-invalid @enderror" type="file" id="report_file" name="report_file">
                            @error('report_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Add Record</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h4>Health History for: <strong>{{ $patient->name }}</strong></h4></div>
                <div class="card-body">
                    @forelse ($healthRecords as $record)
                        <div class="alert alert-info">
                            <p><strong>Record Date:</strong> {{ $record->created_at->format('Y-m-d H:i') }}</p>
                            <p><strong>Doctor:</strong> {{ $record->doctor->name }}</p>
                            <!-- Link to view uploaded file -->
                            @if ($record->file_path)
                                <p><strong>Attachment:</strong> <a href="{{ asset('storage/' . $record->file_path) }}" target="_blank">View Attached Report</a></p>
                            @endif
                            <hr>
                            <div>{!! nl2br(e($record->details)) !!}</div>
                            <hr>
                            <p class="text-muted small">Record Hash: {{ $record->record_hash }}</p>
                        </div>
                    @empty
                        <p class="text-center">No health records found for this patient.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <a href="{{ route('doctor.dashboard') }}" class="btn btn-outline-secondary mb-3">← Back to Dashboard</a>
            
            <!-- This is a placeholder for our AJAX success messages -->
            <div id="ajax-success-alert" class="alert alert-success" style="display: none;"></div>

            <div class="card mb-4">
                <div class="card-header"><h4>Add New Health Record for: <strong>{{ $patient->name }}</strong></h4></div>
                <div class="card-body">
                    <!-- Added an ID to the form -->
                    <form id="addRecordForm" action="{{ route('doctor.patient.records.store', $patient->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="details" class="form-label">Record Details (Symptoms, Diagnosis, etc.)</label>
                            <textarea class="form-control" id="details" name="details" rows="5" required></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="report_file" class="form-label">Attach Medical Report (PDF, JPG, PNG)</label>
                            <input class="form-control" type="file" id="report_file" name="report_file">
                            <div class="invalid-feedback"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Record</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h4>Health History for: <strong>{{ $patient->name }}</strong></h4></div>
                <!-- Added an ID to the list container -->
                <div class="card-body" id="recordList">
                    @forelse ($healthRecords as $record)
                        <div class="alert alert-info">
                            <p><strong>Record Date:</strong> {{ $record->created_at->format('Y-m-d H:i') }}</p>
                            <p><strong>Doctor:</strong> {{ $record->doctor->name }}</p>
                            @if ($record->file_path)
                                <p><strong>Attachment:</strong> <a href="{{ asset('storage/' . $record->file_path) }}" target="_blank">View Attached Report</a></p>
                            @endif
                            <hr>
                            <div>{!! nl2br(e($record->details)) !!}</div>
                            <hr>
                            <p class="text-muted small">Record Hash: {{ $record->record_hash }}</p>
                        </div>
                    @empty
                        <p class="text-center" id="no-records-message">No health records found for this patient.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#addRecordForm').on('submit', function (e) {
        e.preventDefault(); // Stop the normal form submission

        let formData = new FormData(this);
        let form = $(this);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false, // Important for file uploads
            contentType: false, // Important for file uploads
            success: function (response) {
                // 1. Show success message
                $('#ajax-success-alert').text(response.message).fadeIn().delay(3000).fadeOut();

                // 2. Reset the form
                form[0].reset();
                
                // 3. Create the HTML for the new record
                let record = response.record;
                let fileLink = record.file_path 
                    ? `<p><strong>Attachment:</strong> <a href="/storage/${record.file_path}" target="_blank">View Attached Report</a></p>`
                    : '';

                let newRecordHtml = `
                    <div class="alert alert-info" style="display:none;">
                        <p><strong>Record Date:</strong> ${new Date(record.created_at).toLocaleString()}</p>
                        <p><strong>Doctor:</strong> ${record.doctor.name}</p>
                        ${fileLink}
                        <hr>
                        <div>${record.details.replace(/\n/g, '<br>')}</div>
                        <hr>
                        <p class="text-muted small">Record Hash: ${record.record_hash}</p>
                    </div>
                `;
                
                // 4. Prepend the new record to the list and fade it in
                $('#no-records-message').hide();
                $(newRecordHtml).prependTo('#recordList').fadeIn();
            },
            error: function (xhr) {
                // Basic error handling - you could expand this to show specific validation errors
                alert('An error occurred. Please check your input and try again.');
                console.log(xhr.responseText);
            }
        });
    });
});
</script>
@endpush