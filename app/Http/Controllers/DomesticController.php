<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domestic;
use App\Models\International;
use App\Models\Firm;
use Illuminate\Support\Facades\Validator;
use DB;

class DomesticController extends Controller
{
    public function index()
    {
        $data = Domestic::orderBy("id","desc")->paginate(20);
        return view("listDomesticCourier",compact('data'));
    }

    public function create()
    {
        $firmNamesQuery = Firm::select(['firm_name', 'firm_price'])->get();
        $firmNamesData = $firmNamesQuery->map(function ($item, $key) {
            return [
                "label" => $item->firm_name,
                "value" => $item->firm_name,
                "price" => $item->firm_price,
            ];
        });
        
        $data['firm_names'] = $firmNamesData->toJson();

        $courierCompaniesQuery = International::select('courier_company')
            ->union(Domestic::select('courier_company'));

        $data['courier_companies'] = $courierCompaniesQuery->distinct()->pluck('courier_company')->toJson();

        return view('addDomesticCourier',$data);
    }

    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(),[
            'parcel_number' => 'required|unique:domestic_couriers',
            'courier_company' => 'required',
            'firm_name' => 'required',
            'city' => 'required',
            'state' => 'required',
            'address' => 'required',
            'cash_cod' => 'required',
            'payment_mode' => 'required',
            'weight' => 'required',
            'price' => 'required',
            'date' => 'required|date',
        ]);

        if ($validatedData->fails()) {
            return back()->withErrors($validatedData)->withInput();
        }

        $data = new Domestic();
        $data->parcel_number = $request->parcel_number;
        $data->courier_company = $request->courier_company;
        $data->firm_name = $request->firm_name;
        $data->city = $request->city;
        $data->state = $request->state;
        $data->address = $request->address;        
        $data->cash_cod = $request->cash_cod;
        $data->payment_mode = $request->payment_mode;
        $data->weight = $request->weight;
        $data->price = $request->price;
        $data->courier_date = date('Y-m-d', strtotime($request->date));
        $data->is_delivery = ($request->is_delivery == "on") ? 1 : 0 ;
        
        $data->save();
        return redirect()->route('dashboard')->with('success', 'Data has been stored successfully.');
    }

    public function edit($id)
    {
        $data['data'] = Domestic::find($id);
        if(empty($data['data']))
        {
            return view('404');
        }

        $firmNamesQuery = Firm::select(['firm_name', 'firm_price'])->get();
        $firmNamesData = $firmNamesQuery->map(function ($item, $key) {
            return [
                "label" => $item->firm_name,
                "value" => $item->firm_name,
                "price" => $item->firm_price,
            ];
        });
        
        $data['firm_names'] = $firmNamesData->toJson();

        $courierCompaniesQuery = International::select('courier_company')->union(Domestic::select('courier_company'));

        $data['courier_companies'] = $courierCompaniesQuery->distinct()->pluck('courier_company')->toJson();

        return view("editDomesticCourier",$data);
    }

    public function update(Request $request, $id)
    {
        $data = Domestic::find($id);
        if(empty($data))
        {
            return view('404');
        }

        $validatedData = Validator::make($request->all(),[
            'courier_company' => 'required',
            'firm_name' => 'required',
            'city' => 'required',
            'state' => 'required',
            'address' => 'required',
            'cash_cod' => 'required',
            'payment_mode' => 'required',
            'weight' => 'required',
            'price' => 'required',
            'date' => 'required|date',
        ]);

        if ($validatedData->fails()) {
            return back()->withErrors($validatedData)->withInput();
        }

        $data->courier_company = $request->courier_company;
        $data->firm_name = $request->firm_name;
        $data->city = $request->city;
        $data->state = $request->state;
        $data->address = $request->address;        
        $data->cash_cod = $request->cash_cod;
        $data->payment_mode = $request->payment_mode;
        $data->weight = $request->weight;
        $data->price = $request->price;
        $data->courier_date = date('Y-m-d', strtotime($request->date));
        $data->is_delivery = ($request->is_delivery == "on") ? 1 : 0 ;
        
        $data->save();
        return back()->with('success', 'Data has been updated successfully.');
    }

    public function destroy($id)
    {
        $data = Domestic::find($id);
        if($data)
        {
            $data->delete();
            return back()->with('success', 'Data has been deleted successfully.');
        }else{
            return back()->with('error', 'Sorry! Something Went Wrong.');
        }
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword;
        $field_names = (!empty($request->field_names)) ? $request->field_names : array();
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $query = Domestic::query();
        // Search keyword in specified columns
        if (!empty($keyword) && !empty($field_names)) {
            $query->where(function ($q) use ($field_names, $keyword) 
            {
                foreach ($field_names as $field) {
                    $q->orWhere($field, 'LIKE', '%' . $keyword . '%');
                }
            });
        }

        // Date query for the courier date column
        if (!empty($start_date) && !empty($end_date)) {
            $formattedStartDate = date('Y-m-d', strtotime($start_date));
            $formattedEndDate = date('Y-m-d', strtotime($end_date));
            
            $query->whereBetween('courier_date', [$formattedStartDate, $formattedEndDate]);
        }

        $data = $query->orderBy("id","desc")->paginate(20);
        return view('searchResultDomesticCourier', compact('data', 'keyword', 'field_names', 'start_date', 'end_date'));
    }
}
