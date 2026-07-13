<!DOCTYPE html>
<html>

<head>
    <title>E-Commerce Admin Panel - Login</title>

    <style>

        body{
            margin:0;
            padding:0;
            background:#f5f5f5;
            font-family:Arial, Helvetica, sans-serif;
        }

        .login-box{
            width:400px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h1{
            text-align:center;
            color:#0d6efd;
            margin-bottom:5px;
        }

        h3{
            text-align:center;
            color:#555;
            margin-bottom:25px;
        }

        label{
            display:block;
            font-weight:bold;
            margin-top:10px;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            background:#0d6efd;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#0b5ed7;
        }

        .success-message{
            background:#d1e7dd;
            color:#0f5132;
            padding:10px;
            border-radius:5px;
            margin-bottom:15px;
        }

        .error-message{
            background:#f8d7da;
            color:#842029;
            padding:10px;
            border-radius:5px;
            margin-bottom:15px;
        }

        a{
            text-decoration:none;
            color:#0d6efd;
        }

        p{
            text-align:center;
            margin-top:20px;
        }

    </style>

</head>

<body>

<div class="login-box">

    <h1>E-Commerce Admin Panel</h1>

    <h3>Login</h3>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter Email">

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter Password">

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">
            Sign Up
        </a>
    </p>

</div>

</body>

</html>