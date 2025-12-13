<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonials;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonials::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonials(),
        ]);
    }

    public function edit(Testimonials $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function store(Request $request)
    {
        Testimonials::create($this->validatedData($request));

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully');
    }

    public function update(Request $request, Testimonials $testimonial)
    {
        $testimonial->update($this->validatedData($request));

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully');
    }

    public function destroy(Testimonials $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted successfully');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'text' => 'required|string',
            'author' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
        ]);
    }
}
