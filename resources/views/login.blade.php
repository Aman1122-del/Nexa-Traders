<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Nexa Traders</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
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
        width: 700px;
        height: 420px;
        background: #1a1a1a;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
      }

      .form-wrapper .image-side {
        flex: 1;
        background: url("images/login-img.jpg") no-repeat center center/cover;
      }

      .form-wrapper .form-side {
        flex: 1;
        padding: 3rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #111;
        position: relative;
      }

      .form-side .brand-name {
        position: absolute;
        top: 20px;
        left: 48%;
        transform: translateX(-50%);
        font-size: 1.8rem;
        color: #41bb5b;
        font-weight: bold;
      }

      .form-side h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #3fc526;
        margin-top: 50px;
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
        opacity: 0; /* hidden initially for animation */
        transform: translateX(-50px);
      }

      .form-side button {
        width: 100%;
        padding: 0.75rem;
        margin-top: 1rem;
        background: #979dbb;
        color: #564578;
        font-size: 1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
        opacity: 0; /* hidden initially */
        transform: translateX(-50px);
      }
      .form-side button:hover {
        background: #8883cb;
      }
      .form-side .signup-link {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.9rem;
        opacity: 0; /* hidden initially */
        transform: translateX(-50px);
      }

      .form-side .signup-link a {
        color: #6fc57a;
        text-decoration: none;
      }

      .form-side .signup-link a:hover {
        text-decoration: underline;
      }

      @media (max-width: 768px) {
        .form-wrapper {
          flex-direction: column;
          width: 90%;
        }

        .form-wrapper .image-side {
          height: 200px;
        }
      }
      .signup-link {
        color: white;
      }
    </style>
  </head>

  <body>
    <div class="form-wrapper">
      <div class="image-side"></div>

      <div class="form-side">
        <div class="brand-name" id="typed-text"></div>

        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit" style="margin-bottom:10px;">Login</button>
        </form>
         <p style="color: white;margin-bottom:10px;text-align:center;">Don't have an account? <a style="color: rgb(255, 0, 0)" href="/register" >Register</a></p>

        <a style="color: green;text-align:center;" href="/password/email">Forgot Password?</a>

        @if ($errors->any())
            <div class="text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
      </div>
    </div>

    <script>
      // GSAP Animation
      gsap.to(".form-side input", {
        x: 0,
        opacity: 1,
        duration: 1,
        stagger: 0.2,
      });

      gsap.to(".form-side button", {
        x: 0,
        opacity: 1,
        duration: 1,
        delay: 0.6,
      });

      gsap.to(".form-side .signup-link", {
        x: 0,
        opacity: 1,
        duration: 1,
        delay: 0.8,
      });

      // Typed.js Typewriter Effect
      var typed = new Typed("#typed-text", {
        strings: ["Nexa Traders"],
        typeSpeed: 100,
        backSpeed: 50,
        loop: true,
      });
    </script>
  </body>
</html>
