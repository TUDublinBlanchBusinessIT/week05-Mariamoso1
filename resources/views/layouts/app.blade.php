<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tennis Club</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>

<body>
    <nav class="navbar navbar-default navbar-static-top">
        <ul class="nav navbar-nav">
            <li><a href="{{ route('members.index') }}">Member List</a></li>
            <li><a href="{{ route('members.create') }}">New Member</a></li>
            <li><a href="{{ route('bookings.index') }}">Booking List</a></li>
            <li><a href="{{ route('courts.index') }}">Court List</a></li>
            <li><a href="{{ route('customers.new') }}">New Customer</a></li>
        </ul>
    </nav>

    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    @yield('content')
                </div>
                <div class="col-lg-2"></div>
            </div>
        </div>
    </div>
</body>
</html>