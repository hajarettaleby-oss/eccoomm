<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            background: #f2f2f2;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .login-box label {
            display: block;
            margin-bottom: 5px;
            color: #444;
            font-weight: bold;
        }

        .login-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .login-box input:focus {
            border-color: #4d5a14ff;
            outline: none;
        }

        .login-box button {
            width: 100%;
            padding: 10px;
            background: #4d5a14ff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .login-box button:hover {
            background:  #4d5a14ff;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .register-btn {
    display: block;
    text-align: center;
    padding: 10px;
    background: #2b4112ff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
}

.register-btn:hover {
    background: #2b4112ff;
}

    </style>
</head>
<body>

<div class="login-box">

    <h2>Login</h2>
      @if (isset($msg))
    <p style="color:red;">{{ $msg }}</p>
@endif
    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif
    
    <form action="{{ route('auth.login') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="text" name="email" required>
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <br>
    <a href="{{ route(name: 'auth.register.form') }}" class="register-btn">Create an Account</a>

</div>


</body>
</html>
