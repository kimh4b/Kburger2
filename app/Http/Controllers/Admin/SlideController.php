<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::latest()->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'required|string|max:100',
        ]);

        Slide::create([
            'title'       => $request->title,
            'description' => $request->description,
            'button_text' => $request->button_text,
        ]);

        return redirect()->route('admin.slides.index')->with('success', 'Slide added!');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'required|string|max:100',
        ]);

        $slide->update([
            'title'       => $request->title,
            'description' => $request->description,
            'button_text' => $request->button_text,
        ]);

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated!');
    }

    public function destroy(Slide $slide)
    {
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Slide deleted!');
    }
}