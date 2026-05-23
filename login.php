<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeBlood - Donor Login</title>
    <style>
        :root {
            --primary-red: #e63946;
            --dark-red: #d90429;
            --light-red: #ffddd2;
            --dark-gray: #1d3557;
            --light-gray: #edf2f4;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .left-column {
            flex: 1;
            background-color: white;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-column {
            flex: 1;
            background: linear-gradient(rgba(230, 57, 70, 0.8), rgba(217, 4, 41, 0.9)), 
                        url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/4bf1b749-99eb-4a31-9dae-959fedfd9e9f.png') no-repeat center center;
            background-size: cover;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .right-column img {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: auto;
            z-index: -1;
        }

        .logo {
            margin-bottom: 2rem;
            text-align: center;
        }

        .logo h1 {
            color: var(--primary-red);
            font-size: 2.5rem;
            font-weight: 800;
        }

        .logo p {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        .login-form {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 2px rgba(230, 57, 70, 0.2);
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background-color: var(--primary-red);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s;
            width: 100%;
        }

        .btn:hover {
            background-color: var(--dark-red);
            transform: translateY(-2px);
        }

        .form-footer {
            margin-top: 2rem;
            text-align: center;
        }

        .form-footer a {
            color: var(--primary-red);
            text-decoration: none;
            margin: 0 0.5rem;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .callout {
            background-color: var(--light-red);
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .error {
            color: var(--primary-red);
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .right-column {
                display: none;
            }
        }

        /* Animation for the blood drop */
        .blood-drop {
            position: absolute;
            width: 60px;
            height: 80px;
            background-color: var(--primary-red);
            border-radius: 60% 60% 60% 60% / 70% 70% 30% 30%;
            transform: rotate(45deg);
            opacity: 0.2;
            animation: float 6s ease-in-out infinite;
        }

        .blood-drop:nth-child(1) {
            top: 20%;
            left: 10%;
            width: 40px;
            height: 60px;
            animation-delay: 0s;
        }

        .blood-drop:nth-child(2) {
            top: 50%;
            left: 70%;
            width: 80px;
            height: 100px;
            animation-delay: 2s;
        }

        .blood-drop:nth-child(3) {
            top: 80%;
            left: 30%;
            width: 60px;
            height: 80px;
            animation-delay: 4s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(45deg);
            }
            50% {
                transform: translateY(-20px) rotate(45deg);
            }
            100% {
                transform: translateY(0) rotate(45deg);
            }
        }
    </style>
</head>
<body>
   <?php include 'menu.php';?>
    <div class="container">
        <div class="left-column">
            <div class="logo">
                <h1>LifeBlood</h1>
                <p>Donate blood. Save lives.</p>
            </div>

            <div class="callout">
                <p>Every donation can save up to 3 lives. Your contribution matters!</p>
            </div>

            <form class="login-form" id="loginForm" method="post" action="loginphp.php">
                <div class="form-group">
                    <label >username</label>
                    <input type="text" class="form-control" id="username" required placeholder="Enter your username" name="fullname">
                    <div class="error" id="emailError">Please enter a valid username</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" required placeholder="Enter your password" name="password">
                    <div class="error" id="passwordError">Password must be at least 6 characters</div>
                </div>

                <button type="submit" aria-live="polite" aria-label="Submit signup form" class="btn">Login</button>

                <div class="form-footer">
                    <a href="#">Forgot password?</a>
                    <a href="signup.php">New donor? Register here</a>
                </div>
            </form>
        </div>

        <div class="right-column">
            <div class="blood-drop"></div>
            <div class="blood-drop"></div>
            <div class="blood-drop"></div>
            
            <div class="hero-text">
                <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Make a Difference</h2>
                <p style="font-size: 1.1rem; max-width: 500px; line-height: 1.7;">
                    Join our community of blood donors and help save lives every day. Your single donation can provide hope for patients in critical need.
                </p>
            </div>
            
            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a63ce643-9788-4fe6-b564-4acc202436c7.png" alt="Close-up of medical professional holding blood donation bag with red heart symbol in background" />
        </div>
    </div>


</body>
</html>

