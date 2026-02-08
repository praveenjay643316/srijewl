<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Test</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<button id="payBtn">Pay Now</button>

<script>
document.getElementById('payBtn').onclick = function () {

    fetch("/api/v1/payment/create-order", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Authorization": "Bearer ExUArGKeHoOAmxs3TinGOcpM12hITAaO6V34FwlFd08cd3ad"
        },
        body: JSON.stringify({
            enrollment_id: 18,
            scheme_amount:500000
            
        })
    })
    .then(res => res.json())
    .then(data => {

        let options = {
            key: "rzp_test_S6OgGv9EyBUwxi",
            amount: data.data.amount * 100,
            currency: "INR",
            order_id: data.data.razorpay_order_id,

            handler: function (response) {

                console.log(response);

                fetch("/api/v1/payment/verify", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Authorization": "Bearer ExUArGKeHoOAmxs3TinGOcpM12hITAaO6V34FwlFd08cd3ad"
                    },
                    body: JSON.stringify({
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        enrollment_id: 18,
                        scheme_amount:500000
                    })
                })
                .then(res => res.json())
                .then(result => {
                    alert(result.message);
                });
            }
        };

        let rzp = new Razorpay(options);
        rzp.open();
    });
};
</script>

</body>
</html>
