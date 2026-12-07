<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CropSection;
class CropSectionController extends Controller
{

 public function index()
    {
        $hero = CropSection::first();

        return view('admin.cropsection.index', compact('hero'));
    }

    
       public function store(Request $request)
    {
        CropSection::create([
            'image' => $request->image,
            'heading' => $request->heading,
            'description' => $request->description,
        
        ]);

        return redirect()->back()->with(
            'success',
            'Message sent successfully!'
        );
    }
}
