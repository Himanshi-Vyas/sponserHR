<?php

namespace App\Http\Controllers;

use Auth;

use Hash;

use Mail;

use Cache;

use Cookie;

use App\Models\Page;

use App\Models\User;

use App\Models\Blog;

use Illuminate\Support\Str;

use App\Models\ProductQuery;

use Illuminate\Http\Request;

use App\Models\AffiliateConfig;

use App\Models\CustomerPackage;

use App\Utility\CategoryUtility;

use Illuminate\Support\Facades\View;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Response;

use Illuminate\Auth\Events\PasswordReset;

use App\Mail\SecondEmailVerifyMailManager;

use App\Models\ContactUS;

use App\Models\Team;

use App\Models\DemoEnquiry;

use Illuminate\Support\Facades\Validator;

use App\Mail\ApplyEmailManager;

use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Http;



class HomeController extends Controller
{

    public function index()
    {

        $ids = [36, 33, 31, 26, 25, 24];

        $blogs = Blog::whereIn('id', $ids)->get()->sortBy(function ($blog) use ($ids) {
            return array_search($blog->id, $ids);
        })->values();

        return view('frontend.index', compact('blogs'));
    }


    public function login()
    {

        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('frontend.user_login');
    }


    public function __construct()
    {
        //$this->middleware('auth');
    }


    public function privacy_policy()
    {
        $page =  Page::where('type', 'privacy_policy_page')->first();
        return view("frontend.policies.privacypolicy", compact('page'));
    }

    public function terms()
    {
        $page =  Page::where('type', 'terms_conditions_page')->first();
        return view("frontend.policies.terms", compact('page'));
    }

    public function contact_us()
    {
        return view("frontend.contact_us");
    }

    public function about_us()
    {
        return view("frontend.about");
    }

    public function sponsor_licence_services()
    {
        return view("frontend.sponsor_licence_requirements");
    }

    public function home_office_interview()
    {
        return view("frontend.home_office_interview");
    }

    public function for_employers()
    {
        return view("frontend.for_employers");
    }

    public function self_sponsor_route()
    {
        return view("frontend.self_sponsor_route");
    }

    public function sponsor_licence_requirements()
    {
        return view("frontend.sponsor_licence_requirements");
    }

    public function sponsor_hr_license_services()
    {
        return view("frontend.sponser_license_hr_services");
    }

    public function lead_gen()
    {
        return view("frontend.lead_gen");
    }

    public function tender_writing()
    {
        return view("frontend.tender_writing");
    }

    public function why_us()
    {
        return view("frontend.why_us");
    }

    public function pricing()
    {
        return view("frontend.pricing");
    }

    public function company_register($slug)
    {

        return view("frontend.company_registers", compact('slug'));
    }

    public function company_register_store(Request $request)
    {
        $response = Http::post('https://hr.sponsorhr.co.uk/api/company-register', $request->all());
        $result = $response->json();

        if (isset($result['success']) && !$result['success'] && isset($result['errors'])) {
            return redirect()->back()
                ->withErrors($result['errors'])
                ->withInput();
        }

        $package = $request->package_type;

        switch ($package) {
            case 'micro':
                $paymentUrl = "https://buy.stripe.com/aFa4gt8W16qG6wHb4L6AM00";
                break;
            case 'hr-compliance':
                $paymentUrl = "https://buy.stripe.com/3cI6oBgotdT89IT1ub6AM03";
                break;
            case 'regular':
                $paymentUrl = "https://buy.stripe.com/4gM28lc8daGW2gr0q76AM01";
                break;
            case 'premium':
                $paymentUrl = "https://buy.stripe.com/00w7sF4FL7uK3kvegX6AM02";
                break;
            default:
                return back()->with('error', 'Invalid package type selected.');
        }

        return redirect($paymentUrl);

        switch ($package) {
            case 'micro':
                $amount = "250";
                break;

            case 'hr-compliance':
                $amount = "400";
                break;

            case 'regular':
                $amount = "490";
                break;
            case 'premium':
                $amount = "990";
                break;
            default:
                return back()->with('error', 'Invalid package type selected.');
        }

        $res = stripe_checkout($amount, $request->order_id);

        if($res && $res->url){
            return redirect($res->url);
        } else {
            return back()->with('error', 'Invalid package type selected.');
        }

    }

    

    public function company_register_new($slug)
    {

        return view("frontend.company_registers_new", compact('slug'));
    }


    public function company_register_store_new(Request $request)
    {
        $response = Http::post('https://hr.sponsorhr.co.uk/api/company-register', $request->all());
        $result = $response->json();

        if (isset($result['success']) && !$result['success'] && isset($result['errors'])) {
            return redirect()->back()
                ->withErrors($result['errors'])
                ->withInput();
        }

        $package = $request->package_type;

        switch ($package) {
            case 'micro':
                $paymentUrl = "https://buy.stripe.com/aFa4gt8W16qG6wHb4L6AM00";
                break;
            case 'hr-compliance':
                $paymentUrl = "https://buy.stripe.com/3cI6oBgotdT89IT1ub6AM03";
                break;
            case 'regular':
                $paymentUrl = "https://buy.stripe.com/4gM28lc8daGW2gr0q76AM01";
                break;
            case 'premium':
                $paymentUrl = "https://buy.stripe.com/00w7sF4FL7uK3kvegX6AM02";
                break;
            default:
                return back()->with('error', 'Invalid package type selected.');
        }

        return redirect($paymentUrl);

    }

    public function sponsorhr_compliance()
    {
        return view("frontend.sponsorhr_compliance");
    }

    public function additional_features()
    {
        return view("frontend.additional_features");
    }

    public function contact_us_store(Request $request)
    {

        $data = $request->only([
            'f_name', 'l_name', 'comment', 'email', 'guidance', 'mobile', 'come_from', 'blog_id'
        ]);

        ContactUS::create($data);

        return response()->json(['status' => 1, 'message' => 'Your request has been submitted successfully. Expect a callback from our expert shortly.']);
    }



    public function demo_enquiry_store(Request $request)
    {

        if ($request->verification !== $request->checkcode) {
            return response()->json(['status' => 0, 'message' => 'Invalid verification code. Please try again.']);
        }


        $data = $request->only([
            'name', 'phone', 'website', 'email', 'description'
        ]);

        DemoEnquiry::create($data);

        $emailData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'website' => $request->website,
            'description' => $request->description,
        ];

        // Email parameters
        $emailArray = [
            'view' => 'emails.support_request_demo',
            'subject' => 'DEMO ENQUIRY FORM',
            'from' => env('MAIL_FROM_ADDRESS'),
            'data' => $emailData,
        ];

        try {
            $recipients = [
                'info@globaldesign.tech',
            ];

            Mail::to($recipients)->queue(new ApplyEmailManager($emailArray));

        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
        }

        return response()->json(['status' => 1, 'message' => 'Your Demo request has been submitted successfully. Expect a callback from our expert shortly']);
    }

    public function stripe_checkout(Request $request)
    {
        $res = stripe_checkout('250', date('YmdHis'));

        if($res && $res->url){
            return redirect($res->url);
        }

        return $res;
    }

    public function stripe_response(Request $request)
    {
        return $request;

        if($request && $request->status=='succeeded'){



        } elseif ($request && $request->status=='canceled') {
            


        }
    }

    

}

