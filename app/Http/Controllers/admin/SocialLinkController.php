<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    /* =======================================
     * SHOW ALL SOCIAL LINKS (ADMIN PANEL)
     * ======================================= */
    public function index()
    {
        $socials = SocialLink::all();

        // Update path ke folder yang kamu inginkan
        return view('admin.company.socialicon.socialicon', compact('socials'));
    }

    /* =======================
     * STORE (TAMBAH DATA)
     * ======================= */
    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|string|max:50',
            'icon_class' => 'nullable|string|max:100',
            'url' => 'nullable|url',
        ]);

        SocialLink::create([
            'platform' => $request->platform,
            'icon_class' => $request->icon_class,
            'url' => $request->url,
        ]);

        return back()->with('success', 'Social link berhasil ditambahkan!');
    }

    /* =======================
     * UPDATE (EDIT DATA)
     * ======================= */
    public function update(Request $request, $id)
    {
        $request->validate([
            'platform' => 'required|string|max:50',
            'icon_class' => 'nullable|string|max:100',
            'url' => 'nullable|url',
        ]);

        $item = SocialLink::findOrFail($id);

        $item->update([
            'platform' => $request->platform,
            'icon_class' => $request->icon_class,
            'url' => $request->url,
        ]);

        return back()->with('success', 'Social link berhasil diperbarui!');
    }

    /* =======================
     * DELETE (HAPUS DATA)
     * ======================= */
    public function destroy($id)
    {
        $item = SocialLink::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Social link berhasil dihapus!');
    }
}
