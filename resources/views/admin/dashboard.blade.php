<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between">

        <h2>Admin Dashboard</h2>

        <div>

            <a href="{{ route('products.index') }}"
               class="btn btn-primary">
                Products
            </a>

            <a href="{{ route('admin.logout') }}"
               class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-body">

            <h4>
                Welcome Admin
            </h4>

            <p>
                Admin logged in successfully.
            </p>

        </div>

    </div>

</div>

</body>
</html>