<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyContact;
use Illuminate\Http\Request;

class CompanyContactController extends Controller
{
    public function index()
    {
        // Ambil 1 data (jika belum ada, tetap aman)
        $contact = CompanyContact::first() ?? new CompanyContact();

        return view('admin.company.contact.contact', compact('contact'));
    }

    public function update(Request $request)
    {
        $contact = CompanyContact::first() ?? new CompanyContact();

        // Validasi input
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address'      => 'nullable|string',
            'phone'        => 'nullable|string|max:50',
            'whatsapp'     => 'nullable|string|max:50',
            'email1'       => 'nullable|email',
            'email2'       => 'nullable|email',

            // NEWS
            'news_title'   => 'nullable|string|max:255',
            'news_link'    => 'nullable|string|max:255',
            'news_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /* ---------------------------------------
         | UPLOAD GAMBAR NEWS (JIKA ADA)
         ---------------------------------------- */
        if ($request->hasFile('news_image')) {

            // Hapus gambar lama
            if ($contact->news_image && file_exists(public_path('assets/upload/news/'.$contact->news_image))) {
                unlink(public_path('assets/upload/news/'.$contact->news_image));
            }

            // Upload gambar baru
            $file      = $request->file('news_image');
            $filename  = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('assets/upload/news'), $filename);

            $contact->news_image = $filename;
        }

        /* ---------------------------------------
         | UPDATE DATA CONTACT
         ---------------------------------------- */
        $contact->company_name = $request->company_name;
        $contact->address      = $request->address;
        $contact->phone        = $request->phone;
        $contact->whatsapp     = $request->whatsapp;
        $contact->email1       = $request->email1;
        $contact->email2       = $request->email2;

        /* ---------------------------------------
         | UPDATE DATA NEWS
         ---------------------------------------- */
        $contact->news_title   = $request->news_title;
        $contact->news_link    = $request->news_link;

        $contact->save();

        return back()->with('success', 'Data contact & news berhasil diperbarui.');
    }
}
