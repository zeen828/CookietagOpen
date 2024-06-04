<form action="/paypay/newebpay/post" method="POST">
    @csrf
    Email:<input type="email" name="email" value="" required>
    價錢:<input type="text" name="amt" value="320" required>
    <button>付款</button>
</form>