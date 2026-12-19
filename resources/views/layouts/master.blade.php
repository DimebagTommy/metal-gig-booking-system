<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metal Gig Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Metal Gig Booking System</a>

            <div class="navbar-nav flex-row gap-3">
                <a class="nav-link" href="/gigs">Gigs</a>
                <a class="nav-link" href="/venues">Venues</a>
                <a class="nav-link" href="/bookings">Bookings</a>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

</body>
</html>