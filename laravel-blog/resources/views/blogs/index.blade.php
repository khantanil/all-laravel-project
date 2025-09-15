@extends('layout.app')
@section('title', 'All Blogs - CRM | Materialize')
<style>
    /* Reduce bottom margin of alert */
    .container .alert {
        margin-bottom: 0px; /* was ~16px or more */
    }

    /* Reduce top margin of DataTable wrapper */
    #blogTable_wrapper {
        margin-top: 0 !important;
    }
</style>


@section('content')
    <div class="container">
        <h4 class="mb-3">All Blogs</h4>

        <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-2">Add New Blog</a>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <table class="table table-bordered table-striped table-hovered" id="blogTable">
            <thead class="table-dark text-center">
                <tr>
                    <th>S.No</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Tags</th>
                    <th>Status</th>
                    <th>Image</th>
                    <th style="width: 17%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $index => $blog)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $blog->title }}</td>
                 <td>{!! \Illuminate\Support\Str::limit(strip_tags($blog->content), 30) !!}...</td>

                        <td>{{ $blog->author }}</td>
                        <td>{{ $blog->category->name ?? '-' }}</td>
                        <td>
                            @foreach ($blog->tags as $tag)
                                <span class="badge bg-secondary mt-2">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge bg-{{ $blog->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($blog->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Image" width="60"
                                    height="50">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-warning mt-1">Edit</a>

                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline"
                                id="delete-form-{{ $blog->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm mt-1"
                                    onclick="deleteBlog({{ $blog->id }})">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No blogs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
       
    </div>

    <!-- DataTables Scripts -->
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> --}}

    <script>
        $(document).ready(function() {
            $('#blogTable').DataTable({
                paging: true,  
                searching: true,  
                pageLength: 5,  
            });
        });

        function deleteBlog(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You won’t be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
