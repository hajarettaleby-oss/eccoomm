<div style="font-family: 'Poppins', sans-serif;">

    <style>
        .cart-container {
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        .cart-title {
            text-align: center;
            font-size: 26px;
            margin-bottom: 20px;
            font-weight: bold;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 16px;
        }

        table th {
            background-color: #4A4A4A;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: #4A4A4A;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background-color: #6b6b6b;
        }

        .empty {
            text-align: center;
            font-size: 18px;
            color: #777;
        }
    </style>
  <div class="cart-container">
    @if (empty($cart))
    <p class="empty">Your cart is empty.</p>
    <div style="text-align:center;">
        <a href="{{ route('product') }}" class="back-btn">Back to products</a>
    </div>

@else

    <table>
        <tr>
            <th>Product ID</th>
            <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Delete?</th>
                </tr>

                @foreach ($cart as $carts)
                    <tr>
                        <td>{{ $carts[0] }}</td> 
                        <td>{{ $carts[2] }}</td>
                        <td>{{ $carts[3] }} $</td>
                         <td>{{ $carts[1] }}</td>
                       
                        <td>
    <a href="{{ route('cart.delete', $carts[0]) }}">
        <button style="background:#c0392b;color:white;padding:5px 10px;border:none;border-radius:5px;">
            Delete
        </button>
    </a>
</td>

                    </tr>
        @endforeach
    </table>
    <p style="font-size:18px; font-weight:bold; margin-top:15px;">
    Total: {{ $total }} $</p>
    <a href="{{ route('cart.order') }}"
       style="padding:10px 18px; background:#4CAF50; color:white; border-radius:6px;">
       Confirm Order
    </a> <br><br>
    
<br> <br>
    <a href="{{ route('product') }}" class="back-btn">Back</a>

@endif


</div>
</div>