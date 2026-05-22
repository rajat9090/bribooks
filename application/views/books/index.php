<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books | BriBooks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .navbar { box-shadow: 0 2px 16px rgba(15, 23, 42, .06); }
        .page-shell { max-width: 1180px; margin: 0 auto; padding: 28px 16px; }
        .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
        label.error { color: #dc3545; font-size: 13px; margin-top: 4px; }
        .form-control.error { border-color: #dc3545; }
        .table td { vertical-align: middle; }
        .book-cover { width: 48px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb; background: #f8fafc; }
        .book-cover-empty { width: 48px; height: 64px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; border: 1px solid #e5e7eb; color: #94a3b8; font-size: 12px; background: #f8fafc; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white">
    <div class="container-fluid page-shell py-0">
        <a class="navbar-brand fw-semibold" href="<?php echo site_url('books'); ?>">BriBooks</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small"><?php echo html_escape($user_name); ?></span>
            <a class="btn btn-outline-danger btn-sm" href="<?php echo site_url('auth/logout'); ?>">Logout</a>
        </div>
    </div>
</nav>

<main class="page-shell" data-token="<?php echo html_escape($token); ?>">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">Book CRUD</h1>
        </div>
        <button class="btn btn-primary" type="button" id="addBookBtn">Add Book</button>
    </div>

    <div class="panel p-3">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="booksDataTable">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Price</th>
                        <th>Published</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="bookForm" method="post" novalidate>
                <div class="modal-header">
                    <h2 class="modal-title h5" id="bookModalTitle">Add Book</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="book_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="author">Author</label>
                            <input type="text" class="form-control" id="author" name="author">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="isbn">ISBN</label>
                            <input type="text" class="form-control" id="isbn" name="isbn">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="price">Price</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="price" name="price">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="published_date">Published Date</label>
                            <input type="date" class="form-control" id="published_date" name="published_date">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="cover_image">Cover Image</label>
                            <input type="file" class="form-control" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">Allowed: JPG, JPEG, PNG, WEBP. Max size: 2MB.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-block">Current Cover</label>
                            <div id="coverPreview" class="book-cover-empty">No image</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBookBtn">Save Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/scripts'); ?>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script>
$(function() {
    var token = $('main').data('token');
    var bookModal = new bootstrap.Modal($('#bookModal')[0]);
    var booksDataTable = $('#booksDataTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        ordering: true,
        searching: true,
        responsive: true,
        language: {
            search: 'Search:',
            emptyTable: 'No books found.'
        },
        columns: [
            {
                data: 'cover_image',
                orderable: false,
                searchable: false,
                render: function(data) {
                    if (!data) {
                        return '<span class="book-cover-empty">No image</span>';
                    }

                    return '<img class="book-cover" src="<?php echo base_url(); ?>' + data + '" alt="Book cover">';
                }
            },
            { data: 'title', render: $.fn.dataTable.render.text() },
            { data: 'author', render: $.fn.dataTable.render.text() },
            { data: 'isbn', render: $.fn.dataTable.render.text() },
            {
                data: 'price',
                render: function(data) {
                    return 'Rs. ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { data: 'published_date', render: $.fn.dataTable.render.text() },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return '<button class="btn btn-sm btn-outline-primary me-1 editBook" data-id="' + data + '">Edit</button>' +
                        '<button class="btn btn-sm btn-outline-danger deleteBook" data-id="' + data + '">Delete</button>';
                }
            }
        ]
    });

    function authHeaders() {
        return { Authorization: 'Bearer ' + token };
    }

    function showErrors(errors) {
        $('.server-error').remove();
        $.each(errors || {}, function(field, message) {
            $('[name="' + field + '"]').after('<label class="error server-error">' + message + '</label>');
        });
    }

    function loadBooks() {
        $.ajax({
            url: '<?php echo site_url('books/list'); ?>',
            type: 'GET',
            dataType: 'json',
            headers: authHeaders(),
            success: function(response) {
                booksDataTable.clear().rows.add(response.data).draw();
            },
            error: function() {
                Swal.fire('Error', 'Unable to load books.', 'error');
            }
        });
    }

    $('#addBookBtn').on('click', function() {
        $('#bookModalTitle').text('Add Book');
        $('#bookForm')[0].reset();
        $('#book_id').val('');
        $('#coverPreview').attr('class', 'book-cover-empty').html('No image');
        $('.server-error').remove();
        bookModal.show();
    });

    $('#booksDataTable tbody').on('click', '.editBook', function() {
        $.ajax({
            url: '<?php echo site_url('books/show'); ?>/' + $(this).data('id'),
            type: 'GET',
            dataType: 'json',
            headers: authHeaders(),
            success: function(response) {
                $.each(response.data, function(field, value) {
                    if (field !== 'cover_image' && $('#' + field).length) {
                        $('#' + field).val(value);
                    }
                });
                $('#book_id').val(response.data.id);
                if (response.data.cover_image) {
                    $('#coverPreview').attr('class', '').html('<img class="book-cover" src="<?php echo base_url(); ?>' + response.data.cover_image + '" alt="Book cover">');
                } else {
                    $('#coverPreview').attr('class', 'book-cover-empty').html('No image');
                }
                $('#bookModalTitle').text('Edit Book');
                $('.server-error').remove();
                bookModal.show();
            },
            error: function(xhr) {
                var response = xhr.responseJSON || {};
                Swal.fire('Error', response.message || 'Book not found.', 'error');
            }
        });
    });

    $('#booksDataTable tbody').on('click', '.deleteBook', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Delete this book?',
            text: 'This will hide the book but keep it in the database.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete'
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: '<?php echo site_url('books/remove'); ?>/' + id,
                type: 'POST',
                dataType: 'json',
                headers: authHeaders(),
                success: function(response) {
                    Swal.fire('Deleted', response.message, 'success');
                    loadBooks();
                },
                error: function(xhr) {
                    var response = xhr.responseJSON || {};
                    Swal.fire('Error', response.message || 'Delete failed.', 'error');
                }
            });
        });
    });

    $('#bookForm').validate({
        rules: {
            title: { required: true, minlength: 2 },
            author: { required: true, minlength: 2 },
            isbn: { required: true },
            price: { required: true, number: true, min: 0 },
            published_date: { required: true }
        },
        submitHandler: function(form) {
            $('.server-error').remove();
            $('#saveBookBtn').prop('disabled', true).text('Saving...');

            $.ajax({
                url: '<?php echo site_url('books/save'); ?>',
                type: 'POST',
                dataType: 'json',
                data: new FormData(form),
                processData: false,
                contentType: false,
                headers: authHeaders(),
                success: function(response) {
                    bookModal.hide();
                    Swal.fire('Success', response.message, 'success');
                    loadBooks();
                },
                error: function(xhr) {
                    var response = xhr.responseJSON || {};
                    showErrors(response.errors);
                    Swal.fire('Error', response.message || 'Save failed.', 'error');
                },
                complete: function() {
                    $('#saveBookBtn').prop('disabled', false).text('Save Book');
                }
            });
        }
    });

    loadBooks();
});
</script>
</body>
</html>
