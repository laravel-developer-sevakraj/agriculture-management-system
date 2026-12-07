<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;  
class AdminController extends Controller
{
    public function index(){

    // Total contacts count   
     $totalContacts = Contact::count();  
         // Latest 5 contacts
          $recentContacts = Contact::latest()->take(5)->get();
          return view('admin.index', compact(           
              'totalContacts',          
                 'recentContacts'       
                   ));   
    }   
  
}
