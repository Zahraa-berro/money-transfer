<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Test Payment</title>
  <script src="https://js.stripe.com/v3/"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #0d1117;
      color: #f0f6fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background-color: #161b22;
      padding: 30px;
      border-radius: 12px;
      width: 360px;
      box-shadow: 0 0 10px rgba(255,255,255,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    #card-element {
      padding: 12px;
      background-color: #0d1117;
      border: 1px solid #30363d;
      border-radius: 6px;
      margin-bottom: 15px;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      background-color: #0d1117;
      border: 1px solid #30363d;
      border-radius: 6px;
      color: #f0f6fc;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #238636;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background-color: #2ea043;
    }
    #message {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Stripe Credit Card Payment</h2>
    <div id="card-element"></div>
    <button id="pay-btn">Pay Now</button>
    <div id="message"></div>
  </div>

  <script>
    const params = new URLSearchParams(window.location.search);

    const stripe = Stripe("{{ config('services.stripe.key') }}");
    const elements = stripe.elements();
    const cardElement = elements.create("card", { style: { base: { color: "#f0f6fc" } } });
    cardElement.mount("#card-element");

    document.getElementById("pay-btn").addEventListener("click", async () => {
      const amount = params.get("amount");
      if (!amount || amount <= 0) {
        document.getElementById("message").textContent = "Enter a valid amount.";
        return;
      }

      const res = await fetch("/stripe/create-payment-intent", {
        method: "POST",
          headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ amount: amount, currency: "usd" }),
      });

      const data = await res.json();
      const { clientSecret } = data;

      const result = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
          card: cardElement,
          billing_details: { name: "Banking app" },
        },
      });

      if (result.error) {
        document.getElementById("message").textContent = result.error.message;
      } else if (result.paymentIntent.status === "succeeded") {
        document.getElementById("message").textContent = "✅ Payment successful, generating receipt...";

  const res = await fetch("/transfers/cash/after-payment", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      beneficiary_id: params.get("beneficiary_id"),
      amount: params.get("amount"),
      notes: params.get("notes"),

        // SEND FEES
      fixed_fee: params.get("fixed_fee"),
      percentage_fee: params.get("percentage_fee"),
      total_fee: params.get("total_fee"),
      total_debit: params.get("total_debit")
    })
  });

  const data = await res.json();

   if (data.success && data.receipt_url) {
    document.getElementById("message").textContent = "✅ Transfer saved. Loading receipt...";

    // Open receipt in new tab
    

    // Redirect back to Transfers page after short delay
    setTimeout(() => {
      window.location.href = data.redirect; // or your route name path
    }, 1000);
  } else {
    document.getElementById("message").textContent =
      data.error || "Transfer recorded, but no receipt generated.";
  }
            }
    })
  </script>
</body>
</html>
