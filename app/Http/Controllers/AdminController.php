<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

use App\Models\Product;

use Artisan;

use Cache;

use CoreComponentRepository;

class AdminController extends Controller

{

    public function admin_dashboard(Request $request)
    {   

        $root_categories = Category::where('level', 0)->get();

        return view('backend.dashboard', compact('root_categories'));

    }


    function clearCache(Request $request)
    {

        Artisan::call('optimize:clear');

        flash(translate('Cache cleared successfully'))->success();

        return back();

    }



}



