<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABC Library</title>
    <link rel="stylesheet" href="./bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #1e293b;" data-bs-theme="dark">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="./assets/logo.jpeg" alt="Logo" width="50" height="40">
                ABC Library
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Manage student</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Manage Book</a>
                    </li>
                </ul>
                <button class="btn btn-light">Sign Out</button>
            </div>

        </div>
    </nav>

</body>
</html>