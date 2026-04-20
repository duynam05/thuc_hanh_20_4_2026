<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f8fafc;
        }

        .card {
            max-width: 640px;
            margin: auto;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 28px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 12px;
        }

        .row {
            margin: 10px 0;
        }

        button {
            padding: 10px 18px;
            border: none;
            background: #e11d48;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Thông tin người dùng</h2>

        @if (session('success'))
            <p style="color: #166534;">{{ session('success') }}</p>
        @endif

        @if (auth()->user()->avatar)
            <img src="{{ auth()->user()->avatar }}" alt="Avatar">
        @endif

        <p class="row"><strong>Tên tài khoản:</strong> {{ auth()->user()->name }}</p>
        <p class="row"><strong>Email:</strong> {{ auth()->user()->email ?? 'Không có' }}</p>
        <p class="row"><strong>Provider:</strong> {{ auth()->user()->provider }}</p>

        <hr>

        <p class="row"><strong>Họ tên sinh viên:</strong> Trịnh Duy Nam</p>
        <p class="row"><strong>Mã sinh viên:</strong> {{ auth()->user()->student_id ?? '23810310255' }}</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Đăng xuất</button>
        </form>
    </div>
</body>
</html>
