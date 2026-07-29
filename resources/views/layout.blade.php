<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f4f4f4; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f1f1f1; }
        a.button {
            display: inline-block; margin-bottom: 15px; padding: 10px 15px;
            background: #4CAF50; color: white; text-decoration: none; border-radius: 4px;
        }
    </style>
</head>
<body>
        <div style="padding: 10px; background: #333; color: white; text-align: right;">
        @auth
            Welcome, {{ Auth::user()->name }} |
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; text-decoration: underline;">
                    Logout
                </button>
            </form>
        @endauth
    </div>
    @yield('content')
</body>
</html>