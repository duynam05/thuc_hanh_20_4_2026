<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            margin: 10px;
            text-decoration: none;
            color: #fff;
            border-radius: 6px;
        }

        .google {
            background: #db4437;
        }

        .facebook {
            background: #1877f2;
        }

        .msg {
            margin: 15px auto;
            width: 400px;
            max-width: 100%;
            padding: 10px;
            border-radius: 6px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <h1>Đăng nhập hệ thống</h1>

    @if (session('success'))
        <div class="msg success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="msg error">{{ session('error') }}</div>
    @endif

    <a class="btn google" href="{{ route('social.redirect', 'google') }}">
        Đăng nhập với Google
    </a>

    <a class="btn facebook" href="{{ route('social.redirect', 'facebook') }}">
        Đăng nhập với Facebook
    </a>
</body>
</html>
