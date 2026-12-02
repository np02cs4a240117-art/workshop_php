<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root { font-family: Arial, sans-serif; color: #1f2937; background: #f3f4f6; }
        body { margin: 0; }
        nav { background: #111827; padding: 1rem; }
        nav a { color: white; margin-right: 1rem; text-decoration: none; }
        main { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .success { background: #dcfce7; border: 1px solid #86efac; padding: .75rem; border-radius: 6px; }
        .errors { background: #fee2e2; border: 1px solid #fca5a5; padding: .75rem; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: .75rem; text-align: left; }
        .actions { display: flex; gap: .5rem; align-items: center; }
        .actions form { margin: 0; }
        .field { margin-bottom: 1rem; }
        label { display: block; font-weight: bold; margin-bottom: .35rem; }
        input, textarea, select { width: 100%; box-sizing: border-box; padding: .65rem; border: 1px solid #d1d5d7; border-radius: 5px; }
        button, .button { display: inline-block; border: 0; border-radius: 5px; background: #2563eb; color: white; padding: .65rem 1rem; text-decoration: none; cursor: pointer; }
        .danger { background: #dc2626; }
        @media (max-width: 700px) { table { display: block; overflow-x: auto; } .actions { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>
    <main>
        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
