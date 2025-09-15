@extends('layout.app')
@section('title', 'Add Blogs - CRM | Materialize')

@section('content')
    <div class="container">
        <h4>Add New Blog</h4>

        {{-- Show Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="blogForm" class="form-ajax-submit" action="{{ route('blogs.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="mb-3">
                <label>Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
                <small id="title_error" class="invalid-feedback"></small>
            </div>

            <!-- Content -->
            <div class="mb-3">
                <label>Content</label>
                <textarea id="content" name="content" class="form-control" rows="2">{{ old('content') }}</textarea>
                <small id="content_error" class="invalid-feedback"></small>
            </div>

            <!-- Author -->
            <div class="mb-3">
                <label>Author</label>
                <input type="text" id="author" name="author" class="form-control" value="{{ old('author') }}">
                <small id="author_error" class="invalid-feedback"></small>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label>Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <small id="category_id_error" class="invalid-feedback"></small>
            </div>

            <!-- Tags (multi) -->
            <div class="mb-3">
                <label>Tags</label>
                <select id="tags" name="tags[]" class="form-select select2" multiple>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}"
                            {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                <small id="tags_error" class="invalid-feedback"></small>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label>Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <small id="status_error" class="invalid-feedback"></small>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label>Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small id="image_error" class="invalid-feedback"></small>
            </div>

            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
        </form>

        <div class="form-messages mt-3"></div>

    </div>
@endsection

{{-- Select2 Init Script --}}
@push('scripts')
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select tags"
            });
        });
    </script>

    <script type="text/javascript">
        tinymce.init({
            selector: 'textarea#content',
            width: 1000,
            height: 300,
            plugins: [
                'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor', 'pagebreak',
                'searchreplace', 'wordcount', 'visualblocks', 'visualchars', 'code', 'fullscreen',
                'insertdatetime',
                'media', 'table', 'emoticons', 'help'
            ],
            toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
                'forecolor backcolor emoticons | help',
            menu: {
                favs: {
                    title: 'My Favorites',
                    items: 'code visualaid | searchreplace | emoticons'
                }
            },
            menubar: 'favs file edit view insert format tools table help',
            content_css: 'css/content.css'
        });
    </script>
@endpush
