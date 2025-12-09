<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProject;
use Illuminate\Http\Request;

class CompanyProjectController extends Controller
{
    public function index()
    {
        $projects = CompanyProject::latest()->get();
        return view('admin.company.project.project', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required',
            'category' => 'required',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload Image
        $filename = time() . '-' . uniqid() . '.' . $request->image->extension();
        $request->image->move(public_path('assets/upload/projects/'), $filename);

        CompanyProject::create([
            'title'    => $request->title,
            'category' => $request->category,
            'image'    => $filename, // disimpan filename saja
        ]);

        return back()->with('success', 'Project berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $project = CompanyProject::findOrFail($id);

        $request->validate([
            'title'    => 'required',
            'category' => 'required',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $filename = $project->image;

        if ($request->hasFile('image')) {

            // Hapus gambar lama
            $oldPath = public_path('assets/upload/projects/' . $project->image);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }

            // Upload gambar baru
            $filename = time() . '-' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/upload/projects'), $filename);
        }

        $project->update([
            'title'    => $request->title,
            'category' => $request->category,
            'image'    => $filename,
        ]);

        return back()->with('success', 'Project berhasil diperbarui');
    }

    public function destroy($id)
    {
        $project = CompanyProject::findOrFail($id);

        // Hapus gambar
        $imagePath = public_path('assets/upload/projects/' . $project->image);
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }

        $project->delete();

        return back()->with('success', 'Project berhasil dihapus');
    }
}
