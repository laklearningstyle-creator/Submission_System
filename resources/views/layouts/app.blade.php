<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Assignment Submission System</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}

    <aside class="w-72 bg-slate-900 text-white">

        <div class="p-8 border-b border-slate-700">

            <h1 class="text-2xl font-bold">

                🎓 Assignment System

            </h1>

        </div>

        <nav class="p-5 space-y-2">

            <a href="/dashboard" class="block p-4 rounded-xl hover:bg-blue-600">
                Dashboard
            </a>

            <a href="/courses" class="block p-4 rounded-xl hover:bg-blue-600">
                Courses
            </a>

            <a href="/assignments" class="block p-4 rounded-xl hover:bg-blue-600">
                Assignments
            </a>

            <a href="/submissions" class="block p-4 rounded-xl hover:bg-blue-600">
                Submissions
            </a>

            <a href="/grades" class="block p-4 rounded-xl hover:bg-blue-600">
                Grades
            </a>

            <a href="/reports" class="block p-4 rounded-xl hover:bg-blue-600">
                Reports
            </a>

        </nav>

    </aside>

    <main class="flex-1 p-8">

        @yield('content')

    </main>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>