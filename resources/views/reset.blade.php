<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reset Password</title>
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- left Section -->
    <div class="left-div"></div>
    <!-- Right Section -->
    <div class="right-div">
      <h3 class="title">Nexa Traders</h3>
      <h2 class="form-title">Forgot Password</h2>
      <form action="">
        <label>Email Address</label>
        <input type="email" placeholder="Enter your Email" name="" required />

        <label>New Password</label>
        <input
          type="password"
          placeholder="Enter new Password"
          name=""
          required
        />
        <label>Confirm Password</label>
        <input
          type="password"
          placeholder="Confirm Password"
          name=""
          required
        />

        <button type="submit" name="">Reset</button>
      </form>
    </div>
  </body>
</html>
