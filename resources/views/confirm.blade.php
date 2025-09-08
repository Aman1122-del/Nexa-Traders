<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Place Order - Nexa Traders</title>
    <style>
      body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        /* background-color: #000; */
        /* background: url("https://pngtree.com/freebackground/e-commerce-summer-gourmet-sushi-overlooking-full-screen-poster-template_1012466.html")
          no-repeat center center fixed;
        background-size: cover; */
        color: black;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100vh;
        text-align: center;
      }

      h1 {
        font-size: 2rem;
        margin-bottom: 10px;
      }

      p {
        color: black;
        font-size: 1rem;
        margin-bottom: 30px;
      }

      .btn {
        padding: 12px 25px;
        font-weight: bold;
        font-size: 16px;
        background-color: #00ff88;
        color: #000;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease;
        margin-bottom: 10px;
      }

      .btn:hover {
        background-color: #00e676;
      }
    </style>
  </head>
  <body>
    <h1>Thanks for Placing Your Order!</h1>
    <p>Your order has been received. Please confirm to proceed.</p>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form id="confirmForm" method="POST" action="{{ route('order.confirm') }}">
    @csrf
    <button id="confirmBtn" class="btn" type="submit">
        Confirm Order
    </button>
</form>

<script>
  document.getElementById('confirmForm').addEventListener('submit', function () {
      const btn = document.getElementById('confirmBtn');
      btn.innerText = 'Confirmed';
      btn.disabled = true;
  });
</script>



   <button class="btn" onclick="window.location.href='/product'">
  Continue Shopping
</button>



  </body>
