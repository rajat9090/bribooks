<?php $title = 'Login'; $this->load->view('layouts/auth_header', compact('title')); ?>
<main class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4">
            <h1 class="h4 mb-1">BriBooks Login</h1>
            <p class="text-muted mb-4">Sign in to manage books.</p>

            <form id="loginForm" method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="email">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="current-password">
                </div>
                <button class="btn btn-primary w-100" type="submit" id="loginBtn">Login</button>
            </form>

            <p class="text-center mt-3 mb-0">
                New user? <a href="<?php echo site_url('auth/register'); ?>">Create account</a>
            </p>
        </div>
    </div>
</main>
<?php $this->load->view('layouts/scripts'); ?>
<script>
$(function() {
    $('#loginForm').validate({
        rules: {
            email: { required: true, email: true },
            password: { required: true }
        },
        submitHandler: function(form) {
            $('.server-error').remove();
            $('#loginBtn').prop('disabled', true).text('Please wait...');

            $.ajax({
                url: '<?php echo site_url('auth/sign_in'); ?>',
                type: 'POST',
                dataType: 'json',
                data: $(form).serialize(),
                success: function(response) {
                    window.location.href = response.redirect;
                },
                error: function(xhr) {
                    var response = xhr.responseJSON || {};
                    $.each(response.errors || {}, function(field, message) {
                        $('[name="' + field + '"]').after('<label class="error server-error">' + message + '</label>');
                    });
                    Swal.fire('Error', response.message || 'Login failed.', 'error');
                },
                complete: function() {
                    $('#loginBtn').prop('disabled', false).text('Login');
                }
            });
        }
    });
});
</script>
</body>
</html>
