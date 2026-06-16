<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domestic;
use App\Models\International;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactEmail;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $currentMonth = Carbon::now()->format('Y-m');
        $data['domestic'] = Domestic::where('courier_date',date("Y-m-d"))->orderBy("id","desc")->get();
        $data['international'] = International::where('courier_date',date("Y-m-d"))->orderBy("id","desc")->get();

        $data['domestic_courier_count'] = Domestic::where('courier_date','like',$currentMonth.'%')->count();
        $data['international_courier_count'] = International::where('courier_date','like',$currentMonth.'%')->count();

        return view('dashboard',$data);
    }

    public function home()
    {
        return view('home');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactUs(Request $request)
    {

        $validatedData = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'phone' => 'required|string|max:20',
        'message' => 'required|string|max:1000',
        ]);
    
        if ($validatedData->fails()) {
            return back()->withErrors($validatedData)->withInput();
        }
    
        try {
            Mail::to('chetangarg25@gmail.com')->send(new ContactEmail($request->all()));
            return redirect()->route('contact')->with('success', 'Email sent successfully.');
        } catch (\Exception $e) {
            return redirect()->route('contact')->with('error', 'Failed to send Email. Error: ' . $e->getMessage());
        }
        
    }
}
