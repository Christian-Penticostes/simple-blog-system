<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Simple Project | Register</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #D9D9D9;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        .register-form {
            width: 400px; 
            height: auto; 
            padding: 30px;
            box-shadow: 0px 0px 20px 4px #333333;
            border-radius: 10px;
            background: #d9d9d9ae;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin: 0 0 30px 0;
            font-size: 32px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px; 
        }

        .input-error {
            color: red;
            font-size: 13px;
            position: absolute;
            top: 100%;
            left: 0;
        }

        input {
            width: 100%;
            height: 40px;
            border-radius: 10px;
            border: 1px solid black;
            padding-left: 15px;
            font-size: 16px;
            box-sizing: border-box;
        }

        button {
            border: none;
            height: 35px;
            width: 100px;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 0;
        }

        form {
            margin-bottom: 15px;
        }

        hr {
            margin: 20px 0;
        }

        p {
            text-align: center;
            font-size: 14px;
            margin: 0;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="register-form">
        <h1>Register</h1>
        <form action="/register" method="POST">
            @csrf

            <div class="input-group">
                <label for="username">Username:</label><br>
                <input type="text" name="username" placeholder="Enter your username" value="{{ old('username') }}">
                @error('username')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="name">Full Name:</label><br>
                <input type="text" name="name" placeholder="Enter your full name" value="{{ old('name') }}">
                @error('name')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="email">Email:</label><br>
                <input type="text" name="email" placeholder="Enter your email" value="{{ old('email') }}">
                @error('email')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="password">Password:</label><br>
                <input type="password" name="password" placeholder="Enter your password" value="{{ old('password') }}">
                @error('password')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="con_password">Confirm Password:</label><br>
                <input type="password" name="con_password" placeholder="Confirm your password">
                @error('con_password')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: center; align-items: center;">
                <button type="submit">Register</button>
            </div>
        </form>
        <hr>
        <p>Already have an account? <a href="/">Login</a></p>
    </div>
</body>
</html>