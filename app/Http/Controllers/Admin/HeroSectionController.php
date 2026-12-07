<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSection;
class HeroSectionController extends Controller
{
     public function index()
    {
        $hero = HeroSection::first();

        return view('admin.HeroSection.index', compact('hero'));
    }


     public function store(Request $request)
    {
         HeroSection::create([
                   'badge' => $request->badge,
                    'heading' => $request->heading,
                     'description' => $request->description,
                    'image' => $request->image,
                     ]);

                         $image = null;

    if ($request->hasFile('image')) {

        $image = $request->file('image')->store('hero', 'public');

    }
    
         return back()->with('success', 'Hero Section Updated Successfully!');

        $request->validate([
            'badge' => 'required',
            'heading' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
            
       
    
   ]);
}

}
