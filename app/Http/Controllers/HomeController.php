<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;
class HomeController extends Controller
{
    public function index(){
        return view('index');
    }
    public function Homelayout(){
        return view('Homelayout');
    }
    public function About(){
        return view('About');
    }
    
    public function crops(){
        return view('crops');
    }
    public function Services(){
        return view('Services');
    }
     public function contact(){
         return view('contact');
     }

     //.. Form ka data store ..//

       public function store(Request $request)
    {
        contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phonenumber' => $request->phonenumber,
            'message' => $request->message,
        ]);

        return redirect()->back()->with(
            'success',
            'Message sent successfully!'
        );
    }



}
