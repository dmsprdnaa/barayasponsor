<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyService;
use Illuminate\Http\Request;

class CompanyServiceController extends Controller
{
    public function index()
    {
        $services = CompanyService::all();
        return view('admin.company.services.service', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'desc'  => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageName = null;

        // Upload image jika ada
        if ($request->hasFile('image')) {
            $imageName = time() . '-' . $request->image->getClientOriginalName();
            $request->image->move(public_path('assets/upload/services/'), $imageName);
        }

        CompanyService::create([
            'title' => $request->title,
            'desc'  => $request->desc,
            'image' => $imageName,
        ]);

        return redirect()
            ->route('admin.company.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'desc'  => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $service = CompanyService::findOrFail($id);

        $imageName = $service->image;

        // Jika ada gambar baru
        if ($request->hasFile('image')) {

            // Hapus gambar lama jika ada
            if ($imageName && file_exists(public_path('assets/upload/services/' . $imageName))) {
                unlink(public_path('assets/upload/services/' . $imageName));
            }

            // Upload gambar baru
            $imageName = time() . '-' . $request->image->getClientOriginalName();
            $request->image->move(public_path('assets/upload/services/'), $imageName);
        }

        // Update data
        $service->update([
            'title' => $request->title,
            'desc'  => $request->desc,
            'image' => $imageName,
        ]);

        return redirect()
            ->route('admin.company.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = CompanyService::findOrFail($id);

        // Hapus gambar jika ada
        if ($service->image && file_exists(public_path('assets/upload/services/' . $service->image))) {
            unlink(public_path('assets/upload/services/' . $service->image));
        }

        $service->delete();

        return redirect()
            ->route('admin.company.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
