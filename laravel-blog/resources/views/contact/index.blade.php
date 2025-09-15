@extends('layout.app')
@section('title', 'All Contact - CRM | Materialize')


@section('content')
<div class="container">
    <h2 class="text-center">Contact Messages</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

     <table class="table table-bordered table-striped table-hovered" id="contactTable">
        <thead class="table-dark text-center">
            <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Date</th>
                {{-- <th style="width: 17%">Action</th> --}}
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $index => $contact)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><span class="truncate-cell" title="{{ $contact->name }}">{{ $contact->name }}</span></td>
                    <td>
                        <a href="mailto:{{ $contact->email }}" class="truncate-cell" title="{{ $contact->email }}">
                            {{ $contact->email }}
                        </a>
                    </td>
                    <td><span class="truncate-cell" title="{{ $contact->subject }}">
                        {!! \Illuminate\Support\Str::limit(strip_tags($contact->subject), 30) !!}
                    </span></td>
                    <td>{{ optional($contact->created_at)->format('Y-m-d') }}</td>
                    
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No contacts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- DataTables (same vibe as your blogs page) --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
            $('#contactTable').DataTable({
                paging: true,  
                searching: true,  
                pageLength: 10,  
            });
        });
</script>


@endsection

