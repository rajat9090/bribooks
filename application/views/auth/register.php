<?php $title = 'Register'; $this->load->view('layouts/auth_header', compact('title')); ?>
<main class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4">
            <h1 class="h4 mb-1">Create Account</h1>
            <p class="text-muted mb-4">Register to start managing books.</p>

            <form id="registerForm" method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" autocomplete="name">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="email">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" autocomplete="new-password">
                </div>
                <button class="btn btn-primary w-100" type="submit" id="registerBtn">Register</button>
            </form>

            <p class="text-center mt-3 mb-0">
                Already registered? <a href="<?php echo site_url('auth/login'); ?>">Login</a>
            </p>
        </div>
    </div>
</main>
<?php $this->load->view('layouts/scripts'); ?>
<script>
$(function() {
    $('#registerForm').validate({
        rules: {
            name: { required: true, minlength: 2 },
            email: { required: true, email: true },
            password: { required: true, minlength: 6 },
            confirm_password: { required: true, equalTo: '#password' }
        },
        submitHandler: function(form) {
            $('.server-error').remove();
            $('#registerBtn').prop('disabled', true).text('Please wait...');

            $.ajax({
                url: '<?php echo site_url('auth/sign_up'); ?>',
                type: 'POST',
                dataType: 'json',
                data: $(form).serialize(),
                success: function(response) {
                    Swal.fire('Success', response.message, 'success').then(function() {
                        window.location.href = '<?php echo site_url('auth/login'); ?>';
                    });
                },
                error: function(xhr) {
                    var response = xhr.responseJSON || {};
                    $.each(response.errors || {}, function(field, message) {
                        $('[name="' + field + '"]').after('<label class="error server-error">' + message + '</label>');
                    });
                    Swal.fire('Error', response.message || 'Registration failed.', 'error');
                },
                complete: function() {
                    $('#registerBtn').prop('disabled', false).text('Register');
                }
            });
        }
    });
});
</script>
</body>
</html>
