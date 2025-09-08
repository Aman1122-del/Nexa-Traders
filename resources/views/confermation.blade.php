<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Confirmed - Nexa Traders</title>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
    <style>

    </style>
  </head>
  <body>
    <div class="container">
      <svg class="checkmark" viewBox="0 0 52 52">
        <circle cx="26" cy="26" r="25" />
        <path d="M14 27 l7 7 l16 -16" />
      </svg>
      <h1>Order Confirmed!</h1>
      <p>
        Thank you for shopping with
        <strong style="color: #fff">Nexa Traders</strong>.
      </p>
      <div class="order-box">

        <p
          class="small-text"
          style="
            border: 2px solid red;
            padding: 4px;
            color: white;
            font-size: 15px;
          "
        >
          You will recive a confirmation email Shortly
        </p>
      </div>

      <div class="buttons">

       <button class="btn" onclick="window.location.href='/product'">
  Continue Shopping
</button>

      </div>
    </div>
  </body>
</html>
