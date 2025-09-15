<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>

<body style="background-color:#f5f5f5; padding: 30px;">
    <div class="container">
        <div class="card z-depth-2">
            <div class="card-content">
                <h5 class="card-title">Reset Your Password</h5>
                <p>Hello,</p>
                <p>You requested to reset your password. Click the button below:</p>
                <p class="center-align" style="margin: 20px 0;">
                    <a href="{{ $resetLink }}" class="btn waves-effect waves-light blue">Reset Password</a>
                </p>
                <p>If you did not request this, you can safely ignore this email.</p>
            </div>
            <div class="card-action grey lighten-4">
                <small>This link will expire after some time for security reasons.</small>
            </div>
        </div>
    </div>
</body>

</html>
