<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\Subscriber;

use App\Models\ContactUS;

use App\Models\Remark;

use Auth;

use Carbon\Carbon;

class SubscriberController extends Controller


{

    public function __construct() {


        // Staff Permission Check

        $this->middleware(['permission:view_all_subscribers'])->only('index');

        $this->middleware(['permission:delete_subscriber'])->only('destroy');


    }


    public function index()


    {

        $subscribers = Subscriber::orderBy('created_at', 'desc')->paginate(15);

        return view('backend.marketing.subscribers.index', compact('subscribers'));

    }


    public function create()

    {

        //

    }


    public function store(Request $request)

    {

        $subscriber = Subscriber::where('email', $request->email)->first();

        if($subscriber == null){

            $subscriber = new Subscriber;

            $subscriber->email = $request->email;

            $subscriber->save();

            flash(translate('You have subscribed successfully'))->success();



        }


        else{

            flash(translate('You are already a subscriber'))->success();

        }

        return back();

    }

    public function show($id)

    {

        //

    }



    public function edit($id)

    {

        //

    }



    public function update(Request $request, $id)

    {

        //

    }



    public function destroy($id)
    {

        Subscriber::destroy($id);

        flash(translate('Subscriber has been deleted successfully'))->success();


        return redirect()->route('subscribers.index');

    }

    public function contact_enquiry(Request $request)
    {

        $query = ContactUS::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('mobile', 'like', '%' . $request->search . '%')
                  ->orWhere('comment', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start_date = Carbon::parse($request->start_date)->startOfDay();
            $end_date = Carbon::parse($request->end_date)->endOfDay();

            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        if ($request->filled('follow_date')) {
            $follow_date = Carbon::parse($request->follow_date)->startOfDay();
            $remarkLeadIds = Remark::whereDate('followup_date', $follow_date)->pluck('lead_id');

            if ($remarkLeadIds->isNotEmpty()) {
                $query->whereIn('id', $remarkLeadIds);
            } else {
                $query->whereNull('id');
            }
        }

        $data = $query->orderBy('id', 'desc')->paginate(10);

        return view('backend.contact_us.index', compact('data'));
    }


    public function destroys($id)
    {

         ContactUS::destroy($id);

        flash(translate('Contact US has been deleted successfully'))->success();

        return redirect()->route('contact-enquiry');

    }



    public function RemarkSave($id, Request $request)
    {
        $request->validate([
            'followup_type' => 'required|array',
            'description' => 'required|string',
            'followup_date' => 'nullable|date'
        ]);

        $params = [
            'lead_id' => $id,
            'user_id' => Auth::user()->id,
            'description' => $request->description,
            'followup_type' => json_encode($request->followup_type), 
            'followup_date' => $request->followup_date
        ];

        Remark::create($params);

        return redirect()->route('contact-enquiry');
    }

    public function ShowRemark($id)
    {
        $data = Remark::where('lead_id',$id)->orderBy('id', 'desc')->get();

        return view('backend.contact_us.show_remark', compact('data'));
    }

    public function delete($id)
    {
        $remark = Remark::findOrFail($id);
        $remark->delete();

        return redirect()->back()->with('success', 'Remark deleted successfully.');
    }

    public function EditRemark($id, Request $request)
    {
        $request->validate([
            'followup_type' => 'required|array'
        ]);

        Remark::where('id', $id)->update([
            'description' => $request->description,
            'followup_type' => json_encode($request->followup_type),
            'followup_date' => $request->followup_date
        ]);

        $lead = Remark::find($id);
        return redirect()->route('contact-enquiry');
    }






}



