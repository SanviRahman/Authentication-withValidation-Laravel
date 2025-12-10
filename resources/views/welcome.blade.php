<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Buttons</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    body,
    html {
        height: 100%;
        margin: 0;
    }

    .button-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        /* buttons vertically */
        gap: 15px;

        width: 350px;
        /* square size */
        height: 250px;
        /* square size */
        background: #fff;
        border: 2px solid #ddd;
        /* square outline */
        border-radius: 8px;
        /* optional smooth corner */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);

        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .btn {
        padding: 12px 20px;
        font-size: 18px;
        border: none;
        cursor: pointer;
        border-radius: 6px;
        width: 180px;
        /* button width */
    }

    .btn-register {
        background: #4CAF50;
        color: #fff;
    }

    .btn-login {
        background: #007BFF;
        color: #fff;
    }
    </style>
</head>

<body>
    <div class="button-container">
        <button class="btn btn-register">
            <a href="{{ route('signup') }}" style="color: inherit; text-decoration: none;">
                <i class="fas fa-user-plus"></i> Registration
            </a>
        </button>

        <button class="btn btn-login">
            <a href="{{ route('login') }}" style="color: inherit; text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </button>
    </div>


</body>

</html>