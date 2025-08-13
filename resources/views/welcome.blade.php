<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Eza Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .welcome-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .welcome-section h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .welcome-section p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .btn-custom {
            min-width: 150px;
            margin: 5px;
        }
        footer {
            text-align: center;
            padding: 15px 0;
            background: rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="welcome-section">
    <h1>Welcome to Ostad's Project Dashboard</h1>
    <p> web application for secure login and dashboard management.</p>
    <div>
        <a href="{{ url('/login-page') }}" class="btn btn-light btn-custom">Login</a>
        <a href="{{ url('/register-page') }}" class="btn btn-outline-light btn-custom">Register</a>
    </div>
</div>

<footer>
    &copy; {{ date('Y') }} Nowshin Jerin Eza. All rights reserved.
</footer>

</body>
</html>
