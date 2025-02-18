<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function rentProperties()
    {
        return view('properties-for-rent');
    }

    public function saleProperties()
    {
        return view('properties-for-sale');
    }

    public function saleRentProperties()
    {
        return view('properties-for-sale-rent');
    }

    public function featuredProperties()
    {
        return view('featured-properties');
    }

    public function blogs()
    {
        return view('blogs');
    }

    public function featuredBlogs()
    {
        return view('featured-blogs');
    }

    public function missionVision()
    {
        return view('mission-vision');
    }

    public function ourValues()
    {
        return view('our-values');
    }

    public function companyHistory()
    {
        return view('company-history');
    }

    public function testimonials()
    {
        return view('testimonials');
    }

    public function awards()
    {
        return view('awards');
    }

    public function partnerships()
    {
        return view('partnerships');
    }

    public function projects()
    {
        return view('projects');
    }

    public function careers()
    {
        return view('careers');
    }

    public function propertiesFaqs()
    {
        return view('properties-faqs');
    }

    public function team()
    {
        return view('team');
    }

    public function ourServices()
    {
        return view('services');
    }
}
