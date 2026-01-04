<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;
use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Order; 
use App\Models\Quantity; 
use Barryvdh\DomPDF\Facade\Pdf;
class Card extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
 
public function showCart(Request $request)
{
    $cart = $request->session()->get('cart', []);
    $total = 0;

    foreach ($cart as $c) {
        $quantity = (int)$c[1];
        $price    = (float)$c[3];
        $total += $price * $quantity;
    }
$request->session()->put('total', $total);
    return view('showcart', [
        'cart' => $cart,
        'total' => $total
    ]);
}

 public function addToCart(Request $request)
{
    $id  = $request->input('id');
    $quantity = $request->input('quantity', 1);
    $prod = Product::find($id);
    $name = $prod->name;
    $price = $prod->price;

    if (!$request->session()->get('cart')) {
        $request->session()->put('cart', [
            [$id, $quantity, $name, $price]
        ]);
    } else {
        $cart = $request->session()->get('cart');
        foreach ($cart as $i => $c) {
            if ($c[0] == $id) {
                $cart[$i][1] += $quantity;
                $request->session()->put('cart', $cart);
                return redirect('/prods');
            }
        }
        $cart[] = [$id, $quantity, $name, $price];
        $request->session()->put('cart', $cart);
    }
    return redirect('/prods');
}

public function delete(Request $request, $id)
{
    $cart = $request->session()->get('cart', []);
    foreach ($cart as $i => $c) {
        if ($c[0] == $id) {
            array_splice($cart, $i, 1);
            break;
        }
    }
    $request->session()->put('cart', $cart);
    return redirect()->route('cart.show');
}

public function order(Request $request)
{
    // save order
    $o = new Order();
    $o->order_date = date('Y-m-d');
    $o->id_user = $request->session()->get('email');
    $o->save();

    $cart = $request->session()->get('cart', []);
    $total = 0;

    foreach ($cart as $line) {
        $ol = new Quantity();
        $ol->id_order = $o->id;
        $ol->id_product = $line[0];
        $ol->quantity = $line[1];
        $ol->save();

        $total += $line[1] * $line[3];
    }
    $data = [
        'cart'  => $cart,
        'total' => $total,
        'date'  => date('Y-m-d'),
        'user'  => $request->session()->get('email'),
        'order_id' => $o->id,
    ];
    $request->session()->put('cart', []);
    $request->session()->put('total', 0);
    $pdf = PDF::loadView('invoice', $data);
    $maildata = [
    'title' => 'Order Confirmation',
    'body'  => 'Thank you for your order. Your order has been confirmed.',
];

Mail::to(users: $request->session()->get('email'))
    ->send(new OrderMail($maildata));

    return $pdf->download('invoice_order_'.$o->id.'.pdf');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    /*public function pdf(Request $request)
{
    $data = [
        'cart'  => $request->session()->get('cart', []),
        'total' => $request->session()->get('total', 0),
        'date'  => date('Y-m-d'),
        'user'  => $request->session()->get('email'),
    ];

    $pdf = Pdf::loadView('invoice', $data);
    return $pdf->download('invoice.pdf');
}*/


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
