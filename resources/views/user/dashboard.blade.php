<!DOCTYPE html>
<html>
<head>

    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between">

        <h2>User Dashboard</h2>

        <a href="{{ route('user.logout') }}"
           class="btn btn-danger">
            Logout
        </a>

    </div>

    <div class="card mt-4">

        <div class="card-body">

            <h4>
                Welcome User
            </h4>

            <p>
                You are logged in successfully.
            </p>

        </div>

    </div>

</div>

</body>
</html>