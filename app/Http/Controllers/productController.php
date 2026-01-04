<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class productController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    { if (!$request->session()->get('email')) {
        return redirect('/login');
    }
      $prods= Product::all();
        //echo $request->session()->get('Priv');
        return view('product.index')->with(['prods'=>$prods])->with(['name'=>$request->session()->get('name'), 'Priv'=>$request->session()->get('Priv')]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $cats=Category::all();
     return view('product.form')->with(['cats' =>$cats]);
     
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $prod=new Product;
        $prod->name=$request->input('name');
        $prod->price = $request->input('price');
        $prod->description =$request->input('description');
        $prod->production_date =$request->input('production_date');
        $prod->type=$request->input('type');
        $request->validate(['picture'=>'required|image|mimes:png,gif,jpeg | max:500000']);
        $pictureName=uniqid().'.'.$request->picture->extension();
        $request->picture->move(public_path('pictures') , $pictureName);
        $prod->picture=$pictureName;
        $prod->cat_id=$request->input("Category");
        $prod->save();
     return redirect()->route('product');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $prod=Product::find($id);
        return view("product.show")->with(['prod' =>$prod]);
    }
    public function del(Request $request , $id )
    {if (!$request->session()->has('email') or $request->session()->get('Priv') !== 'admin') {
        return redirect('/login');
    }
        $prod=Product::find($id);
        $prod->delete();
         return redirect()->route('product');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request , string $id)
    {
        if (!$request->session()->has('email') or $request->session()->get('Priv') !== 'admin') {
        return redirect('/login');
    }
        $prod=Product::find($id);
        $cats=Category::all();
        return view('product.update')->with(['prod' =>$prod ,'cats' => $cats]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request)
{
    if (!$request->session()->has('email') or $request->session()->get('Priv') !== 'admin') {
        return redirect('/login');
    }
    $id= $request->input('id');
   $prod = Product::find($id);
    $prod->name = $request->input('name');
    $prod->price = $request->input('price');
    $prod->description = $request->input('description');
    $prod->production_date = $request->input('production_date');
    $prod->type = $request->input('type');
    $prod->picture ='';
    $prod->cat_id=$request->input("Category");
    $prod->save();

    return redirect()->route('product');
}
public function search(Request $request){
    $criteria = $request->input('keyword');
    $prods=Product::where('name','like',$criteria)->get();
      return view('product.index')->with([
        'prods' => $prods,
        'email' => $request->session()->get('email'),
        'password' => $request->session()->get('password'),
        'Priv' => $request->session()->put('Priv')
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
