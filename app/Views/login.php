<!doctype html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="p-4">
    <div class="container" style="max-width:480px;">
        <h3>Login</h3>

        <div id="msg" class="mt-2"></div>

        <form id="loginForm">
            <input class="form-control mb-2" name="email" type="email" placeholder="Email" required />
            <input class="form-control mb-2" name="password" type="password" placeholder="Password" required />
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="/register" class="btn btn-secondary">Sign-up</a>
        </form>
    </div>

    <script>
        $(document).ready(function() {

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                $('#msg').text(''); 

                let email = $('input[name="email"]').val().trim();
                let password = $('input[name="password"]').val().trim();
                let error = '';

                if (email === '') {
                    error = 'Email is required';
                } else if (!/^\S+@\S+\.\S+$/.test(email)) {
                    error = 'Enter a valid email';
                } else if (password === '') {
                    error = 'Password is required';
                } else if (password.length < 6) {
                    error = 'Password must be at least 6 characters';
                }

                if (error) {
                    $('#msg').html('<div class="alert alert-danger">' + error + '</div>');
                    return;
                }

                $.ajax({
                    url: '/login',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {

                        if (res.token) {
                            localStorage.setItem('token', res.token);
                            $('#msg').html('<div class="alert alert-success">Login successful! Redirecting...</div>');
                            setTimeout(() => {
                                window.location.href = '/posts';
                            }, 1000);
                        } else {
                            $('#msg').html('<div class="alert alert-danger">Invalid response from server</div>');
                        }
                    },
                    error: function(xhr) {
                        let msg = "Something went wrong";
                        try {
                            let json = JSON.parse(xhr.responseText);
                            msg = json.error || xhr.responseText;
                        } catch (e) {
                            msg = xhr.responseText;
                        }
                        $('#msg').html('<div class="alert alert-danger">' + msg + '</div>');
                    }
                });
            });

        });
    </script>

</body>

</html>