<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyAboutItem;
use App\Models\CompanyAbout;
use Illuminate\Http\Request;

class CompanyAboutItemController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        $about = CompanyAbout::first();

        // Jika belum ada about, buat default
        if (!$about) {
            $about = CompanyAbout::create([
                'description' => '',
                'image' => null
            ]);
        }

        CompanyAboutItem::create([
            'title' => $request->title,
            'desc' => $request->desc,
            'about_id' => $about->id,
        ]);

        return redirect()
            ->route('admin.company.about.index')
            ->with('success', 'Item berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        $item = CompanyAboutItem::findOrFail($id);

        $item->update([
            'title' => $request->title,
            'desc'  => $request->desc,
        ]);

        return redirect()
            ->route('admin.company.about.index')
            ->with('success', 'Item berhasil diperbarui.');
    }


    public function destroy($id)
    {
        CompanyAboutItem::findOrFail($id)->delete();

        return redirect()
            ->route('admin.company.about.index')
            ->with('success', 'Item berhasil dihapus.');
    }
}
