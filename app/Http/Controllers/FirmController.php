<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Firm;
use Illuminate\Support\Facades\Validator;
use DB;

class FirmController extends Controller
{
    public function index(Request $request)
    {
        $data = Firm::orderBy("id","desc")->paginate(20);
        return view("listFirms",compact('data'));
    }


    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(),[
            'firm_name' => 'required|unique:firms',
            'firm_price' => 'required',
        ]);

        if ($validatedData->fails()) {
            return back()->withErrors($validatedData)->withInput();
        }

        $data = new Firm();
        $data->firm_name = $request->firm_name;
        $data->firm_price = $request->firm_price;
        
        $data->save();
        return redirect()->route('listFirms')->with('success', 'Data has been stored successfully.');
    }

   
    public function destroy($id)
    {
        $data = Firm::find($id);
        if($data)
        {
            $data->delete();
            return back()->with('success', 'Data has been deleted successfully.');
        }else{
            return back()->with('error', 'Sorry! Something Went Wrong.');
        }
    }

   
}
