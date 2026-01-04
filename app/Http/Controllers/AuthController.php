<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function show()
    {
        return view('auth_form');
    }

    /**
     * Handle login
     */
   public function login(Request $request)
{
        $email = $request->email;
        $name = $request->name;
        $pass  = md5($request->password);
        $Priv  = $request->Priv;
        $user = User::where('email', '=',$email)
                    ->where('password', '=',$pass)
                     ->where('name', '=',$name)
                    ->orwhere('Priv', '=',$Priv)
                    ->first();
        //print_r($user);
        if ($user) {
            $user = User::where('email', '=',$email)->get();
            $user[0]->Priv;
            //dd($user);
            $request->session()->put('email', $request->email);
             $request->session()->put('name', $request->name);
            $request->session()->put('Priv', $user[0]->Priv);

        return redirect('/prods');
        }
        else{
        return view('auth_form')->with(['msg' => 'Invalid email or password']);
    }
    }
public function showRegister()
{
    return view('regist_form');
}

public function register(Request $request)
{
    $name  = $request->input('name');
    $email = $request->input('email');
    $pass  = $request->input('password');
    $exist = User::where('email', '=', $email)->get();
    if (count($exist) > 0) {
        return back()->with('error', 'Email already exists!');
    }
    $user = new User;
    $user->name = $name;
    $user->email = $email;
    $user->password = $pass;
    $user->save();

    return redirect()->route('auth.login');
}
     public function logout(Request $request)
{
    $request->session()->forget('email'); 
    //$request->session()->forget('cart'); 
    return redirect('/login');
}


    public function index()
    {
        //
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
