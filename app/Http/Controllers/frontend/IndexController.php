<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Categories\Category;
use App\Models\Clients\Client;
use App\Models\News\News;
use App\Models\Performances\Performance;
use App\Models\Profiles\Profile;
use App\Models\Projects\Project;
use App\Models\Services\Service;
use App\Models\Sliders\Slider;
use Illuminate\Http\Request;

class IndexController extends Controller
{

    public function index()
    {
        $clients = Client::orderBy('id', 'DESC')->get();
        $sliders = Slider::all();
        $news = News::orderBy('id', 'DESC')->take(4)->get();
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        $projects = Project::orderBy('id', 'DESC')->take(3)->get();
        $performances = Performance::orderBy('id', 'DESC')->get();
        return view('frontend.index')->with(['clients' => $clients, 'sliders' => $sliders, 'news' => $news, 'projects' => $projects, 'performances' => $performances, 'newsfooter' => $newsfooter]);
    }


    public function contacts()
    {
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.contacts')->with(['newsfooter' => $newsfooter]);
    }


    public function abouts()
    {
        $clients = Client::orderBy('id', 'DESC')->get();
        $abouts = Profile::all();
        $performances = Performance::orderBy('id', 'DESC')->get();
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.abouts')->with(['clients' => $clients, 'abouts' => $abouts, 'performances' => $performances, 'newsfooter' => $newsfooter]);
    }


    public function experiences()
    {
        $category = Category::orderBy('id', 'DESC')->get();
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.experiences')->with(['category' => $category, 'newsfooter' => $newsfooter]);
    }

    public function experiencesdetails($id)
    {
        $experiencesdetails = Project::findOrFail($id);
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.experiencesdetails')->with(['experiencesdetails' => $experiencesdetails, 'newsfooter' => $newsfooter]);
    }

    public function experienceslist($title)
    {
        $experienceslist = Category::where('title', $title)->first();
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.experienceslist')->with(['experienceslist' => $experienceslist, 'newsfooter' => $newsfooter]);
    }


    public function news()
    {
        $news = News::orderBy('id', 'DESC')->paginate(10);
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.news')->with(['news' => $news, 'newsfooter' => $newsfooter]);
    }

    public function newsdetails($id)
    {
        $newsdetails = News::findOrFail($id);
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.newsdetails')->with(['newsdetails' => $newsdetails, 'newsfooter' => $newsfooter]);
    }

    public function services()
    {
        $services = Service::orderBy('id', 'DESC')->get();
        $newsfooter = News::orderBy('id', 'DESC')->take(4)->get();
        return view('frontend.pages.services')->with(['newsfooter' => $newsfooter, 'services' => $services]);
    }
}
