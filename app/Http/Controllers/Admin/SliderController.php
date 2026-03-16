<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * List all sliders.
     */
    public function index()
    {
        $sliders = Slider::orderBy('sort_order')->get();

        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show create slider form.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a new slider.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $filename = uniqid() . '.' . $request->file('image')->guessExtension();
        $request->file('image')->move(public_path('uploads/sliders'), $filename);

        Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => 'sliders/' . $filename,
            'link' => $request->link ?: route('shop'),
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Slider created successfully.');
    }

    /**
     * Show edit slider form.
     */
    public function edit($id)
    {
        $slider = Slider::findOrFail($id);

        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update a slider.
     */
    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'link' => $request->link ?: route('shop'),
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image) {
                $oldPath = public_path('uploads/' . $slider->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $filename = uniqid() . '.' . $request->file('image')->guessExtension();
            $request->file('image')->move(public_path('uploads/sliders'), $filename);
            $data['image'] = 'sliders/' . $filename;
        }

        $slider->update($data);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Slider updated successfully.');
    }

    /**
     * Delete a slider.
     */
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        // Delete image file
        if ($slider->image) {
            $filePath = public_path('uploads/' . $slider->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Slider deleted successfully.');
    }
}
