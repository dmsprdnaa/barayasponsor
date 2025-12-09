<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySlider;
use Illuminate\Http\Request;

class CompanySliderController extends Controller
{
    public function index()
    {
        $sliders = CompanySlider::orderBy('id', 'DESC')->get();
        return view('admin.company.slider.slider', compact('sliders'));
    }

    public function create()
    {
        return view('admin.company.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
            'title' => 'required',
        ]);

        // Upload image
        $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('assets/upload/sliders'), $imageName);

        CompanySlider::create([
            'image'       => $imageName,
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,      // sesuai kolom migrasi
            'description' => $request->description,    // sesuai kolom migrasi
        ]);

        return redirect()->route('admin.company.slider.index')
            ->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $slider = CompanySlider::findOrFail($id);
        return view('admin.company.slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = CompanySlider::findOrFail($id);

        $imageName = $slider->image;

        // Jika ada gambar baru
        if ($request->hasFile('image')) {

            // Hapus file lama
            $oldPath = public_path('assets/upload/sliders/' . $slider->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            // Upload gambar baru
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/upload/sliders'), $imageName);
        }

        // Update data
        $slider->update([
            'image'       => $imageName,
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.company.slider.index')
            ->with('success', 'Slider berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $slider = CompanySlider::findOrFail($id);

        // Hapus file gambar
        $path = public_path('assets/upload/sliders/' . $slider->image);
        if (file_exists($path)) {
            unlink($path);
        }

        $slider->delete();

        return back()->with('success', 'Slider berhasil dihapus.');
    }
}
