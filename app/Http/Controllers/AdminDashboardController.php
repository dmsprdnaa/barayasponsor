<?php

namespace App\Http\Controllers;

use App\Models\CompanyProject;
use App\Models\CompanyService;
use App\Models\CompanyContact;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProjects' => CompanyProject::count(),
            'totalServices' => CompanyService::count(),
            'messages'      => 5, // nanti bisa pakai tabel messages
        ]);
    }
}
