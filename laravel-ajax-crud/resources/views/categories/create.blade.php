<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">  
  <title>Create Categories</title>
</head>

<body>


    <!--Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
        aria-hidden="true">
        <form action="" id="ajaxForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="categoryId" id="categoryId">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="categoryName" name="categoryName"
                                placeholder="Enter Category Name">
                            <span class="text-danger" id="categoryNameError"></span>
                        </div>
                        <div class="mb-3">
                            <select name="categorytype" id="categorytype" class="form-control">
                                <option disabled selected>Select Category Type</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Clothing">Clothing</option>
                            </select>
                            <span class="text-danger" id="categorytypeError"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveBtn">Save changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <div class="container">
        <div class="row">
            <div class="d-flex col-12 mt-4 justify-content-end text-center">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#addCategoryModal">
                    Add Category
                </button>
            </div>
            <div class="col-12 mt-3 mx-auto table-responsive">
                <table class="table" id="categoryTable">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <script>
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $('#categoryTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('categories.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });


            $('#modalTitle').html('Add New Category');
            $('#saveBtn').html('Save Category');

            var formData = $('#ajaxForm')[0];

            $('#saveBtn').click(function(e) {
                e.preventDefault();
                var form = new FormData(formData);

                $.ajax({
                    url: "{{ route('categories.store') }}",
                    method: "POST",
                    data: form,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        $('#ajaxForm').trigger("reset");
                        $('#addCategoryModal').modal('hide');
                        if (response) {
                            Swal.fire({
                                title: "Good job!",
                                text: response.success,
                                icon: "success",
                                confirmButtonText: "OK"
                            });
                        }

                        $('#categoryTable').DataTable().ajax.reload();
                    },
                    error: function(error) {
                        if (error) {
                            $('#categoryNameError').text(error.responseJSON.errors
                                .categoryName);
                            $('#categorytypeError').text(error.responseJSON.errors
                                .categorytype);
                        }
                    }
                });
            });

            // Edit button code
            $('body').on('click', '.editBtn', function() {
                var id = $(this).data('id');

                $.ajax({
                    url: '/categories/' + id + '/edit',
                    method: 'GET',
                    success: function(response) {
                        $('#addCategoryModal').modal('show');
                        $('#modalTitle').html('Edit Category');
                        $('#saveBtn').html('Update Category');

                        $('#categoryName').val(response.category.name);
                        $('#categorytype').val(response.category.type);

                        $('#categoryId').val(response.category.id);
                    },
                    error: function(error) {
                        // console.log(error);
                    }
                })
            });

            // Delete button code
           $('body').on('click', '.deleteBtn', function() {
    var id = $(this).data('id');

    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('categories.destroy', '') }}/" + id,
                method: "DELETE",

                success: function(response) {
                    if (response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: response.success,
                            icon: "success",
                            confirmButtonText: "OK"
                        });
                    }
                    $('#categoryTable').DataTable().ajax.reload();
                },
                error: function(error) {
                    Swal.fire({
                        title: "Error!",
                        text: "Something went wrong. Please try again.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            });
        }
    });
});

        });
    </script>
</body>

</html>
