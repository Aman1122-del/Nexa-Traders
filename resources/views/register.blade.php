<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup | Nexa Traders</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
     background: linear-gradient(135deg, rgb(255,0,0), rgb(0,255,0), rgb(0,0,255));
        background-size: 600% 600%;
        animation: gradientShift 10s ease infinite;
      height: 100vh;
      background-color: #0f172b;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

      @keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
    .form-wrapper {
      display: flex;
      width: 780px;
      height: 580px; /* Increased height */
      background: #1a1a1a;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
    }

    .form-wrapper .image-side {
      flex: 1;
      background: url("images/register.jpg") no-repeat center center/cover;
    }

    .form-wrapper .form-side {
      flex: 1;
      padding: 3rem 2rem;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      background: #111;
      position: relative;
    }

    .form-side .brand-name {
      position: relative;
      font-size: 1.8rem;
      color: #54D77D;
      font-weight: bold;
      text-align: center;
      white-space: nowrap;
      margin-bottom: 30px; /* Added space between brand and Signup */
    }

    #typewriter::after {
      content: "|";
      animation: blink 0.7s infinite;
      color: #44a943;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }

    .form-side h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #33a140;
    }

    .form-side input {
      width: 100%;
      padding: 0.75rem;
      margin: 0.5rem 0;
      border: none;
      border-radius: 6px;
      background: #333;
      color: white;
      font-size: 1rem;
    }

    .form-side button {
      width: 100%;
      padding: 0.75rem;
      margin-top: 1rem;
      background: #5b915f;
      color: #000;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .form-side button:hover {
      background: #72d179;
    }

    .form-side .login-link {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.9rem;
      color: white;
    }

    .form-side .login-link a {
      color: #35639d;
      text-decoration: none;
    }

    .form-side .login-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .form-wrapper {
        flex-direction: column;
        width: 90%;
        height: auto;
      }

      .form-wrapper .image-side {
        height: 200px;
      }
    }
  </style>
</head>

<body>
  <div class="form-wrapper">
    <div class="image-side"></div>

    <div class="form-side">
      <div class="brand-name">
        <span id="typewriter"></span>
      </div>

      <h2>Signup</h2>
      <form action="/register" method="POST">
            @csrf
            <input type="text" name="fullname" placeholder="Full Name" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="text" name="phone" placeholder="Phone Number" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit">Create Account</button>
        </form>
        @if (session('success'))
            <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 10px;">
                {!! session('success') !!}
            </div>
        @endif
        @if ($errors->any())
            <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 10px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p style="color: white;text-align:center;margin-top:8px;">Already have an account? <a style="color: red" href="/login">Login</a></p>

    </div>
  </div>

  <script>
    const text = "Nexa Traders";
    let index = 0;
    let deleting = false;
    const speed = 150;
    const pause = 1500;

    function typeWriterLoop() {
      const el = document.getElementById("typewriter");

      if (!deleting && index <= text.length) {
        el.innerHTML = text.substring(0, index++);
        setTimeout(typeWriterLoop, speed);
      } else if (deleting && index >= 0) {
        el.innerHTML = text.substring(0, index--);
        setTimeout(typeWriterLoop, speed / 2);
      } else {
        deleting = !deleting;
        setTimeout(typeWriterLoop, pause);
      }
    }

    window.onload = typeWriterLoop;
  </script>
</body>
</html>
