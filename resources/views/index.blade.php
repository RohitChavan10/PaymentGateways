<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
    <style>
        .payment-button {
            display: inline-flex;
            align-items: center;
            background-color: #6772E5;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }
        .payment-button img { height: 24px; margin-right: 8px; }
        .success { display: none; color: green; font-weight: bold; margin-top: 10px; }
        .error { display: none; color: red; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>

@if(session('error'))
<div style="color: red;">{{ session('error') }}</div>
@endif

<form id="checkout-form" method="POST" action="{{ route('checkout') }}">
    @csrf

    <label for="amount">Amount</label><br>
    <input
        id="amount"
        name="amount"
        type="text"
        value="{{ old('amount', '20.00') }}"
        inputmode="decimal"
        placeholder="e.g. 19.99"
        required
    >
    <br><br>

    <!-- Stripe button -->
    <button type="submit" id="checkout-button" class="payment-button">
        <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe Logo">
        Stripe Checkout
    </button>

    <!-- PayPal -->
    <!-- PayPal button -->
    <button type="button" id="paypal-button" class="payment-button">Pay with PayPal</button>

    <!-- Razorpay -->
    <button type="button" id="razorpay-button" class="payment-button">Pay with Razorpay</button>
    <div id="razorpay-success" class="success">✅ Razorpay payment successful!</div>
    <div id="razorpay-error" class="error">❌ Razorpay payment failed!</div>

    <!-- Cash App -->
    <button type="button" id="cashapp-button" class="payment-button">Pay with Cash App</button>
    <div id="cashapp-success" class="success">✅ Cash App payment successful!</div>
    <div id="cashapp-error" class="error">❌ Cash App payment failed!</div>
</form>

<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>

<!-- PayPal SDK -->
<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=USD&intent=authorize"></script>

<!-- Razorpay SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Stripe: normal form submit, let Laravel redirect
    const stripeForm = document.getElementById('checkout-form');
    stripeForm.addEventListener('submit', function (e) {
        // no e.preventDefault() here — let form submit normally
        document.getElementById('checkout-button').disabled = true;
    });

    // PayPal Buttons
document.getElementById('paypal-button').addEventListener('click', function(e) {
    e.preventDefault(); // prevent the Stripe form submission

    const amount = document.getElementById('amount').value;

    fetch("{{ route('createpaypal') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ amount: amount }),
        credentials: 'same-origin'
    })
    .then(res => res.json())
    .then(data => {
        if (data.id) {
            // Redirect user to PayPal approval URL
            const approveLink = data.links.find(link => link.rel === 'approve');
            if (approveLink) window.location.href = approveLink.href;
        } else {
            alert('Error creating PayPal payment');
        }
    })
    .catch(err => console.error(err));
});

    // Razorpay
    document.getElementById('razorpay-button').addEventListener('click', function() {
        const amount = parseFloat(document.getElementById('amount').value) || 20;
        fetch("{{ route('createrazorpay') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ amount: amount })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.id) throw new Error('No Razorpay order ID returned');
            const options = {
                "key": data.key,
                "amount": data.amount,
                "currency": data.currency,
                "name": "Demo Shop",
                "order_id": data.id,
                "handler": function (response){
                    document.getElementById('razorpay-success').style.display = 'block';
                    document.getElementById('razorpay-error').style.display = 'none';
                },
                "modal": {
                    "ondismiss": function(){ document.getElementById('razorpay-error').style.display = 'block'; }
                }
            };
            new Razorpay(options).open();
        })
        .catch(err => {
            console.error(err);
            document.getElementById('razorpay-error').style.display = 'block';
        });
    });

    // Cash App (via Square)
    document.getElementById('cashapp-button').addEventListener('click', function() {
        const amount = parseFloat(document.getElementById('amount').value) || 20;
        fetch("{{ route('cashapp.create') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ amount: amount })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.payment_url) throw new Error('No Cash App payment URL returned');
            window.open(data.payment_url, "_blank"); // open Cash App checkout page
            document.getElementById('cashapp-success').style.display = 'block';
            document.getElementById('cashapp-error').style.display = 'none';
        })
        .catch(err => {
            console.error(err);
            document.getElementById('cashapp-error').style.display = 'block';
        });
    });

});
</script>
</body>
</html>
