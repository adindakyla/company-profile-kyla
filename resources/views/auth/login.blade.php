<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #3b0a0a, #8b1e1e, #ff3b3b);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container {
        background: #ffffff;
        padding: 40px;
        border-radius: 16px;
        width: 340px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        border: 1px solid rgba(255, 59, 59, 0.2);
    }

    .login-container h2 {
        text-align: center;
        color: #8b1e1e;
        margin-bottom: 22px;
    }

    .login-container input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 10px;
        outline: none;
        transition: 0.3s;
    }

    .login-container input:focus {
        border-color: #ff3b3b;
        box-shadow: 0 0 8px rgba(255, 59, 59, 0.4);
    }

    .login-container button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #8b1e1e, #ff3b3b);
        border: none;
        color: white;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
        margin-top: 10px;
    }

    .login-container button:hover {
        background: linear-gradient(135deg, #ff3b3b, #8b1e1e);
        transform: translateY(-2px);
    }

    .error {
        background: #ffe6e6;
        color: #8b1e1e;
        padding: 10px;
        border-radius: 10px;
        margin-top: 12px;
        text-align: center;
        font-size: 14px;
    }

    .demo-card {
    margin-top: 18px;
    padding: 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, #fff5f5, #ffe1e1);
    border: 1px solid rgba(255, 59, 59, 0.25);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.demo-title {
    font-weight: bold;
    color: #8b1e1e;
    margin-bottom: 10px;
    font-size: 14px;
}

.demo-item {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    margin: 6px 0;
    color: #5a0f0f;
}

.demo-item code {
    background: #fff;
    padding: 2px 8px;
    border-radius: 6px;
    border: 1px solid #ffd0d0;
}

</style>
</head>
<body>

<div class="login-container">

    <div class="login-header">
        <center><img src="{{ asset('images/logo-kyla.png') }}" alt="KYLA Indonesia" style="width: 300px; heigth: 100px;">
</center>
        <div>
            <h2>Login</h2>
        </div>
    </div>

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <div class="demo-card">
        <div class="demo-title">Demo Account</div>

        <div class="demo-item">
            <span>Email</span>
            <code>admin@mail.com</code>
        </div>

        <div class="demo-item">
            <span>Password</span>
            <code>123456</code>
        </div>
    </div>

</div>


</body>
</html>