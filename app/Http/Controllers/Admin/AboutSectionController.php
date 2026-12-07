<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;

class AboutSectionController extends Controller
{
    // About page open karna
    public function index()
    {
        $about = AboutSection::first();

        return view('admin.AboutSection.index', compact('about'));
    }

    // About data store karna
    public function store(Request $request)
    {
        $request->validate([
            'sub_heading' => 'required',
            'heading' => 'required',
            'description' => 'required',
            'description_two' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $about = new AboutSection();

        $about->sub_heading = $request->sub_heading;
        $about->heading = $request->heading;
        $about->description = $request->description;
        $about->description_two = $request->description_two;

        if ($request->hasFile('image')) {
            $about->image = $request->file('image')
                ->store('about', 'public');
        }

        $about->save();

        return redirect()->back()->with('success', 'About Saved Successfully!');
    }
}
