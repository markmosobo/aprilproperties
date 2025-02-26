<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Property;
use App\Models\Blog;
use App\Models\About;
use App\Models\Team;
use App\Models\Mission;
use App\Models\History;
use App\Models\Testimonial;
use App\Models\Award;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\ContactMessage;
use App\Models\BlogCategory;

class FrontEndController extends Controller
{
    public function index()
    {

        $contact = Contact::first(); 
        $about = About::first(); 
        $mission = Mission::first(); 
        $properties = Property::all(); 
        $sliderproperties = Property::orderByDesc('id')->limit(3)->get(); 
        $team = Team::all(); 
        $testimonials = Testimonial::all(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $blogs = Blog::where('status', 1)->limit(2)->get(); 
        $partners = Partner::orderByDesc('id')->limit(5)->get(); 
        return view('welcome', compact('contact', 'about', 'mission', 'properties', 'sliderproperties',
         'team', 'testimonials', 'blogs', 'partners', 'footerblogs'));
    }

    public function about()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $about = About::first(); 
        $team = Team::all(); 
        return view('about', compact('about', 'team', 'contact', 'footerblogs'));
    }

    public function contact()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        return view('contact', compact('contact', 'footerblogs'));
    }

    public function rentProperties()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::where('property_status', 'rent')->paginate(10); // 10 properties per page
        return view('properties-for-rent', compact('properties', 'contact', 'footerblogs'));
    }

    public function saleProperties()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::where('property_status', 'sale')->paginate(10); // 10 properties per page
        return view('properties-for-sale', compact('properties','contact', 'footerblogs'));
    }

    public function saleRentProperties()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::paginate(10); // 10 properties per page
        return view('properties-for-sale-rent', compact('properties', 'contact', 'footerblogs'));
    }

    public function featuredProperties()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::where('featured', 1)->paginate(10); // 10 properties per page
        return view('featured-properties', compact('properties', 'contact', 'footerblogs'));
    }

    public function blogs()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $blogs = Blog::paginate(10); // 10 blogs per page
        return view('blogs', compact('blogs', 'contact', 'footerblogs'))->with('author');
    }

    public function featuredBlogs()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $blogs = Blog::where('featured', 1)->paginate(10); // 10 blogs per page
        return view('featured-blogs', compact('blogs', 'contact', 'footerblogs'));
    }

    public function missionVision()
    {
        $mission = Mission::first(); 
        $contact = Contact::first(); 
        $agents = Team::where('status', 1)->limit(3)->get(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::where('featured', 1)->limit(3)->get(); 
        return view('mission-vision', compact('mission', 'agents', 'properties', 'contact', 'footerblogs'));
    }

    public function ourValues()
    {
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $contact = Contact::first(); 
        return view('our-values', compact('contact', 'footerblogs'));
    }

    public function companyHistory()
    {
        $contact = Contact::first(); 
        $history = History::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $properties = Property::where('featured', 1)->limit(3)->get(); 
        return view('company-history', compact('history','properties', 'contact', 'footerblogs'));
    }

    public function testimonials()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $testimonials = Testimonial::all(); 
        return view('testimonials', compact('testimonials', 'contact', 'footerblogs'));
    }

    public function awards()
    {
        $contact = Contact::first(); 
        $awards = Award::all(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        return view('awards', compact('awards', 'contact', 'footerblogs'));
    }

    public function partnerships()
    {
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $contact = Contact::first(); 
        return view('partnerships', compact('contact', 'footerblogs'));
    }

    public function projects()
    {
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $contact = Contact::first(); 
        return view('projects', compact('contact', 'footerblogs'));
    }

    public function careers()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        return view('careers', compact('contact', 'footerblogs'));
    }

    public function propertiesFaqs()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $faqs =  Faq::all();
        return view('properties-faqs', compact('faqs', 'contact', 'footerblogs'));
    }

    public function team()
    {
        $contact = Contact::first(); 
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $team = Team::all(); 
        return view('team', compact('team', 'contact', 'footerblogs'));
    }

    public function ourServices()
    {
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $contact = Contact::first(); 
        return view('services', contact('contact', 'footerblogs'));
    }

    public function property(Request $request, $id)
    {
        $contact = Contact::first(); 
        $property = Property::where('id', $id)->firstOrFail(); // Ensure property exists
    
        // Get recent properties
        $recentproperties = Property::orderBy('updated_at', 'desc')->limit(3)->get();
    
        // Fetch similar properties based on category and price range (excluding the current property)
        $similarproperties = Property::where('category_id', $property->category_id)
            ->whereBetween('price', [$property->price * 0.9, $property->price * 1.1]) // Similar price range
            ->limit(3)
            ->get();
    
        // Get footer blogs
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
    
        return view('property', compact('property', 'contact', 'recentproperties', 'similarproperties', 'footerblogs'));
    }
    

    public function blog(Request $request, $id)
    {
        $contact = Contact::first(); 
        $blog = Blog::where('id', $id)->first();
        $footerblogs = Blog::where('featured', 1)->limit(2)->get(); 
        $blogcategories = BlogCategory::latest()->limit(5)->get(); 
        $recentblogs = Blog::orderBy('created_at', 'desc') // Order by latest blogs
        ->limit(3)
        ->get();

        return view('blog', compact('blog', 'contact', 'footerblogs', 'blogcategories', 'recentblogs'))->with('author');
    }

    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:15',
            'website' => 'nullable|url',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Save to database (Optional)
        ContactMessage::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'website' => $request->website,
            'message' => $request->message,
            'status' => 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Your message has been sent successfully!',
        ], 200);
    }
}
