<?php


namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Page;

use App\Models\PageTranslation;





class PageController extends Controller

{

    public function get_terms_policy($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return response()->json([
                    'status' => 'true',
                    'msg' => 'Terms Condition details Success', 
                    'data' => $page,
                ], 200);
        }else{
             return response()->json([
                    'status' => 'False',
                    'msg' => 'Terms Condition page Not Found', 
                ], 200);
        }
    }


    public function get_privacy_policy($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return response()->json([
                    'status' => 'true',
                    'msg' => 'Privacy Policy details Success', 
                    'data' => $page,
                ], 200);
        }else{
             return response()->json([
                    'status' => 'False',
                    'msg' => 'Privacy Policy page Not Found', 
                ], 200);
        }

    }


    public function get_shipping_policy($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return response()->json([
                    'status' => 'true',
                    'msg' => 'Shipping details Success', 
                    'data' => $page,
                ], 200);
        }else{
             return response()->json([
                    'status' => 'False',
                    'msg' => 'Shipping Condition page Not Found', 
                ], 200);
        }
    }


    public function get_return_policy($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return response()->json([
                    'status' => 'true',
                    'msg' => 'Return Policy detaits Success', 
                    'data' => $page,
                ], 200);
        }else{
             return response()->json([
                    'status' => 'False',
                    'msg' => 'Return Policy page Not Found', 
                ], 200);
        }

    }


}

