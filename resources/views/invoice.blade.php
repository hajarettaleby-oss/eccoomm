<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Your Cart </h2>

<p><strong>User:</strong> {{ $user }}</p>
<p><strong>Date:</strong> {{ $date }}</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cart as $c)
                <tr>
                    <td>{{ $c[2] }}</td> 
                    <td>{{ $c[1] }}</td>
                    <td>{{ $c[3] }}</td>
                    <td>{{ $c[1] * $c[3] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align: right; margin-top: 15px;">
        Total: {{ $total }} DH
    </h3>

</body>
</html>
