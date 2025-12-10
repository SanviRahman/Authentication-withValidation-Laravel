<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Login Form:</h1>
    <form action="{{ route('logincheck') }}" method="post">
        @csrf
        <!-- Email -->
        <label for="email">Email:</label>
        <input type="email" name="email" placholder="Enter your email" value="{{ old('email') }} ">
        @error('email')
            <span style="color:red">{{ $message }}</span>
        @enderror


        <pre></pre>
        <!-- Name -->
        <label for="password">Password:</label>
        <input type="password" name="password" placholder="Enter your password" value="{{ old('password') }} ">
        @error('password')
            <span style="color:red">{{ $message }}</span>
        @enderror


        <pre></pre>
        <button type="submit">Login</button>
    </form>
</body>

</html>
