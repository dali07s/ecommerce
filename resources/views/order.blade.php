{{-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 space-y-6">
    <h2 class="text-3xl font-bold text-gray-800">Checkout</h2>


       <form action="{{route('order.buy')}}" method="post">

    <!-- Address Form -->
    <div>
      <h3 class="text-xl font-semibold mb-2">Shipping Address</h3>
      <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input class="border p-3 rounded" type="text" name="full name" placeholder="Full Name">
        <input class="border p-3 rounded" type="tel" name="phone" placeholder="Phone Number">
        <input class="border p-3 rounded col-span-2" name="address" type="text" placeholder="Address Line">
        <input class="border p-3 rounded" type="text" name="city" placeholder="City">
        <input class="border p-3 rounded" type="text" name="postal code" placeholder="Postal Code">
        <input class="border p-3 rounded col-span-2" name="note" type="text" placeholder="Notes (optional)">
      </form>
    </div>

    @php
        $amount=0;
    @endphp
    <!-- Cart Summary -->
    <div>
      <h3 class="text-xl font-semibold mb-2">Your Cart</h3>
      @foreach (session('cart',[]) as $key => $value)
      <ul class="divide-y">
        <li class="flex justify-between py-2">
          <span>{{$value['name']}} x{{$value['quantity']}}</span>
          <span>${{$value['price']*$value['quantity']}}</span>
        </li>
      </ul>
      @php
          $amount += $value['price']*$value['quantity'];
     @endphp
      @endforeach
      <li class="flex justify-between py-2 font-bold">
          <span>Total</span>
          <span>${{$amount}}</span>
        </li>
    </div>

    <!-- Delivery Method -->
    <div>
      <h3 class="text-xl font-semibold mb-2">Delivery Option</h3>
      <select class="border p-3 rounded w-full">
        <option value="">Choose delivery company</option>
        <option value="yalidine">Yalidine</option>
        <option value="livraisondz">Livraison DZ</option>
        <option value="naftal">Naftal Express</option>
      </select>
    </div>

    <!-- Payment Method -->
    <div>
      <h3 class="text-xl font-semibold mb-2">Payment</h3>
      <div class="flex items-center gap-4">
        <label class="flex items-center gap-2">
          <input type="radio" name="payment" class="accent-blue-600" checked>
          <span>Cash on Delivery</span>
        </label>
        <label class="flex items-center gap-2">
          <input type="radio" name="payment" class="accent-blue-600">
          <span>Card (Coming Soon)</span>
        </label>
      </div>
    </div>

    <!-- Place Order Button -->
    @csrf
     <div class="text-right">
       <button class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition">
         Place Order
       </button>
    </div>
  </form>
  </div>
</body>
</html> --}}



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 space-y-6">
    <h2 class="text-3xl font-bold text-gray-800">Checkout</h2>

    <!-- Main Form -->
    <form action="{{ route('order.buy') }}" method="POST">
      @csrf

      <!-- Address Form -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Shipping Address</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input class="border p-3 rounded" type="text" name="full_name" placeholder="Full Name" required>
          <input class="border p-3 rounded" type="tel" name="phone" placeholder="Phone Number" required>
          <input class="border p-3 rounded col-span-2" name="address" type="text" placeholder="Address Line" required>
          <input class="border p-3 rounded" type="text" name="city" placeholder="City" required>
          <input class="border p-3 rounded" type="text" name="postal_code" placeholder="Postal Code" required>
          <input class="border p-3 rounded col-span-2" name="notes" type="text" placeholder="Notes (optional)">
        </div>
      </div>

      @php
          $amount = 0;
      @endphp
      
      <!-- Cart Summary -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Your Cart</h3>
        @foreach (session('cart', []) as $key => $value)
        <ul class="divide-y">
          <li class="flex justify-between py-2">
            <span>{{ $value['name'] }} x{{ $value['quantity'] }}</span>
            <span>${{ $value['price'] * $value['quantity'] }}</span>
          </li>
        </ul>
        @php
            $amount += $value['price'] * $value['quantity'];
        @endphp
        @endforeach
        <li class="flex justify-between py-2 font-bold">
          <span>Total</span>
          <span>${{ $amount }}</span>
        </li>
      </div>

      <!-- Delivery Method -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Delivery Option</h3>
        <select class="border p-3 rounded w-full" name="delivery_company" required>
          <option value="">Choose delivery company</option>
          <option value="yalidine">Yalidine</option>
          <option value="livraisondz">Livraison DZ</option>
          <option value="naftal">Naftal Express</option>
        </select>
      </div>

      <!-- Payment Method -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Payment</h3>
        <div class="flex items-center gap-4">
          <label class="flex items-center gap-2">
            <input type="radio" name="payment" value="cash" class="accent-blue-600" checked required>
            <span>Cash on Delivery</span>
          </label>
          <label class="flex items-center gap-2">
            <input type="radio" name="payment" value="card" class="accent-blue-600">
            <span>Card (Coming Soon)</span>
          </label>
        </div>
      </div>

      <!-- Place Order Button -->
      <div class="text-right mt-6">
        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition">
          Place Order
        </button>
      </div>
    </form>
  </div>
</body>
</html>