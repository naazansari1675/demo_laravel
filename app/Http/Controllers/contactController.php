<?php

namespace App\Http\Controllers;
use App\Models\contact;


use Illuminate\Http\Request;

class contactController extends Controller
{
    public function contact_view(){
        return view('demo.contact');
    }

       public function contact(Request $request)
{
     $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        Contact::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
        ]);


    return redirect()->route('about')->with(' successful!');
}

}
