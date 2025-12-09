<?php 

namespace App\Http\Controllers;

use App\Models\CompanySlider;
use App\Models\CompanyAbout;
use App\Models\CompanyAboutItem;
use App\Models\CompanyService;
use App\Models\CompanyProject;
use App\Models\CompanyContact;
use App\Models\SocialLink;

class CompanyPageController extends Controller
{
    public function index()
    {
        $about = CompanyAbout::first();

        return view('company.index', [
            // HERO SLIDER
            'sliders'    => CompanySlider::orderBy('id', 'ASC')->get(),

            // ABOUT
            'about'      => $about,

            // ABOUT ITEMS (sesuai about_id)
            'aboutItems' => CompanyAboutItem::where('about_id', optional($about)->id)->get(),

            // SERVICES
            'services'   => CompanyService::all(),

            // PROJECTS
            'projects'   => CompanyProject::all(),

            // CONTACT
            'contact'    => CompanyContact::first(),

            // SOCIAL MEDIA
            'socials'    => SocialLink::all(),
        ]);
    }
}
