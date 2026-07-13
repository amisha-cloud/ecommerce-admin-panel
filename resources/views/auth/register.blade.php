<!DOCTYPE html>
<html>

<head>
    <title>E-Commerce Admin Panel - Register</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, Helvetica, sans-serif;
            background:#f5f5f5;
        }

        .container{
            width:400px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#0d6efd;
            margin-bottom:5px;
        }

        h3{
            text-align:center;
            color:#555;
            margin-bottom:30px;
        }

        label{
            font-weight:bold;
        }

        input{
            width:100%;
            padding:10px;
            margin:8px 0 15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:5px;
            color:white;
            cursor:pointer;
            font-size:16px;
        }

        .signup{
            background:#198754;
        }

        .login{
            background:#0d6efd;
            margin-top:10px;
        }

        p{
            text-align:center;
        }

        a{
            text-decoration:none;
        }

        .success-message{
    background:#d1e7dd;
    color:#0f5132;
    border:1px solid #badbcc;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
    text-align:center;
}

.error-message{
    background:#f8d7da;
    color:#842029;
    border:1px solid #f5c2c7;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
    text-align:center;
}
    </style>

</head>

<body>

<div class="container">

    <h1>E-Commerce Admin Panel</h1>
    <h3>Sign Up</h3>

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

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label>Name</label>
        <input type="text" name="name" placeholder="Enter Name">

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter Email">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password">

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm Password">

        <button type="submit" class="btn signup">
            Sign Up
        </button>

    </form>

    <a href="{{ route('login') }}">
        <button class="btn login">
            Login
        </button>
    </a>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login Here</a>
    </p>

</div>

</body>
</html>