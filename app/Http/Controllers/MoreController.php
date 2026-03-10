<?php

namespace App\Http\Controllers;

use Auth;

use App\Models\RiskForm;

use App\Models\KYCForm;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Str;

use Carbon\Carbon;


class MoreController extends Controller
{

    public function risk_form(Request $request)
    {
        return view('frontend.more.risk-form');
    }

    public function risk_form_store(Request $request)
    {
        $data['name'] = $request->name;
        $data['father_name'] = $request->father_name;
        $data['mobile'] = $request->mobile;
        $data['email'] = $request->email;
        $data['address'] = $request->address;
        $data['city'] = $request->city;
        $data['state'] = $request->state;
        $data['pincode'] = $request->pincode;
        $data['pan_card'] = $request->pan_card;
        $data['dob'] = $request->dob;
        $data['occupation'] = $request->occupation;
        $data['trading_type'] = $request->trading_type;
        $data['experience'] = $request->experience;
        $data['return_invertment'] = $request->return_invertment;
        $data['yearly_income'] = $request->yearly_income;
        $data['existing_invertments'] = $request->existing_invertments;
        $data['risk'] = $request->risk;
        $data['total_percentage_amount'] = $request->total_percentage_amount;
        $data['emergency_found'] = $request->emergency_found;

        if ($request->hasFile('signature_image')) {
            $image = $request->file('signature_image');
            $imageName = time() . '_signature.' . $image->getClientOriginalExtension();
            $image->move(public_path("uploads/risk/signature"), $imageName);
            $data['signature_image'] = "uploads/risk/signature/" . $imageName;
        }

        RiskForm::create($data);

        return response()->json([
            'status' => 1,
            'message' => 'Your Risk Form has been submitted successfully. Expect a callback from our expert shortly'
        ]);
    }



    public function kyc_form(Request $request)
    {
      return view('frontend.more.kyc-form');
    }


    public function kyc_form_store(Request $request)
    {
        $data = $request->only(['name', 'mobile']); 
        $files = [
            'kyc_form_image' => 'kyc-form',
            'pancard_image' => 'pancard',
            'adhar_front_image' => 'adhar-front',
            'adhar_back_image' => 'adhar-back',
            'signature_image' => 'signature'
        ];

        foreach ($files as $inputName => $folderName) {
            if ($request->hasFile($inputName)) {
                $image = $request->file($inputName);
                $imageName = time() . '_' . $folderName . '.' . $image->getClientOriginalExtension();
                $image->move(public_path("uploads/{$folderName}"), $imageName);
                $data[$inputName] = "uploads/{$folderName}/" . $imageName;
            }
        }

        KYCForm::create($data);

        return response()->json([
            'status'  => 1,
            'message' => 'Your KYC request has been submitted successfully. Expect a callback from our expert shortly.',
        ]);
    }



    public function sebi_circular(Request $request)
    {
        return view('frontend.more.sebi-circular');
    }

}
