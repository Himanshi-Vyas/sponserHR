<?php

namespace App\Http\Controllers;

use App\Models\ContactUS;
use App\Models\DemoEnquiry;
use App\Models\RiskForm;
use App\Models\KYCForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EnquiryController extends Controller
{
    public function domo_enquiry()
    {
        $enquiry = DemoEnquiry::orderBy('id', 'DESC')->paginate(15);

        return view('backend.enquiry.demo_index',compact('enquiry'));
        
    }

    public function contact_enquiry()
    {
        $data['enquiry'] = ContactUS::orderBy('id', 'DESC')->where('come_from', 'Contact Us')->paginate(15);
        return view('backend.enquiry.contact_index',$data);
    }

    

    public function domo_destroy($id)
    {
        DemoEnquiry::find($id)->delete();
        return redirect()->route('admin.domo.enquiry');
    }


    public function contact_destroy($id)
    {
        ContactUS::find($id)->delete();
        return redirect()->route('admin.contact.enquiry');

    }

    
}
