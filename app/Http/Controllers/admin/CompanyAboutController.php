<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyAbout;
use Illuminate\Http\Request;

class CompanyAboutController extends Controller
{
    public function index()
    {
        // Ambil about + semua items nya
        $about = CompanyAbout::with('items')->first();

        // Jika belum ada record, buat default
        if (!$about) {
            $about = CompanyAbout::create([
                'description' => '',
                'image' => null
            ]);
        }

        return view('admin.company.about.about', compact('about'));
    }

    public function update(Request $request)
    {
        $about = CompanyAbout::first() ?? new CompanyAbout();

        // Upload image baru
        if ($request->hasFile('image')) {

            // Hapus gambar lama jika ada
            if ($about->image && file_exists(public_path('assets/upload/about/' . $about->image))) {
                unlink(public_path('assets/upload/about/' . $about->image));
            }

            // Upload gambar baru
            $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/upload/about/'), $imageName);

            $about->image = $imageName;
        }

        // Update deskripsi
        $about->description = $request->description;

        $about->save();

        return back()->with('success', 'Tentang perusahaan berhasil diperbarui.');
    }
}
