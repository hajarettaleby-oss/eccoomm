<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use App\Models\Product;
class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
    return [
        'products' => ProductResource::collection(
            Product::with('category')->get()
        )
    ];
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
    $validated = $request->validate([
        'name'            => 'required|string|max:255',
        'description'     => 'nullable|string',
        'production_date' => 'required|date',
        'type'            => 'required|in:W,U',
        'price'           => 'required|numeric|min:0',
       'file' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        'cat_id'          => 'required|integer',
        
    ]);
    $file = $request->file('file');
    $fileInfo = [
        'original_name' => $file->getClientOriginalName(),
        'extension'     => $file->getClientOriginalExtension(),
        'mime_type'     => $file->getMimeType(),
        'size'          => $file->getSize(),
        'is_valid'      => $file->isValid(),
    ];
    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('pictures'), $fileName);
    $validated['picture'] = $fileName;
    unset($validated['file']);
    $product = Product::create($validated);
    return response()->json([                                                                                                                                                                                                       
        'success' => true,
        'data' => $product,
        'file_info' => $fileInfo 
    ], 201);
}



    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $product = Product::find($id);
    return ['product'=> ProductResource::make($product)];
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $validated = $request->validate([
        'name'            => 'sometimes|string|max:255',
        'description'     => 'nullable|string',
        'production_date' => 'sometimes|date',
        'type'            => 'sometimes|in:W,U',
        'price'           => 'sometimes|numeric|min:0',
        'picture'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        'cat_id'          => 'sometimes|integer',
    ]);

    if ($request->hasFile('picture')) {
        $picture  = $request->file('picture');
        $fileName = time().'_'.uniqid().'.'.$picture->getClientOriginalExtension();
        $picture->move(public_path('pictures'), $fileName);
        $validated['picture'] = $fileName;
    }

    $product->update($validated);

    return response()->json([
        'success' => true,
        'data' => $product
    ], 200);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
$product = Product::find($id);
$product->delete();
return response()->json(null);
}
}
