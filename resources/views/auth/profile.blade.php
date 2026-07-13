<!DOCTYPE html>
<html>

<head>
    <title>User Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            color: green;
            text-align: center;
        }

        h3 {
            margin-top: 25px;
        }

        p {
            font-size: 16px;
        }

        textarea {
            width: 100%;
            resize: none;
            padding: 10px;
        }

        .success {
            color: green;
            font-weight: bold;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Registration Successful</h2>

    <p class="success">Your account has been created successfully.</p>

    <hr>

    <h3>User Details</h3>

    <p>
        <b>Name:</b> {{ $user->name }}
    </p>

    <p>
        <b>Email:</b> {{ $user->email }}
    </p>

    <hr>

    <h3>JWT Token</h3>

    <textarea rows="8" readonly>{{ $token }}</textarea>

</div>

</body>

</html>