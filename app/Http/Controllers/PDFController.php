<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\International;
use App\Models\Domestic;
use DB;
use PDF;

class PDFController extends Controller
{
    public function generatePDF(Request $request)
    {   

        $keyword = $request->keyword;
        $field_names = (!empty($request->field_names)) ? $request->field_names : array();
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        if($request->type == "Domestic")
        {
            $query = Domestic::query();
        }else{
            $query = International::query();
        }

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

        $data = $query->get();
        if($request->type == "Domestic")
        {
            $pdf = PDF::loadView('pdf.domestic_courier_pdf_table', compact('data'))->setPaper('a4', 'landscape');
        }else{
            $pdf = PDF::loadView('pdf.international_courier_pdf_table', compact('data'))->setPaper('a4', 'landscape');
        }

        $filename = Str::random(10) . '.pdf';
        $folder = 'temp';

        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        // Store the file in the "public" disk
        Storage::disk('public')->put($folder . '/' . $filename, $pdf->output());

        $path =  $filename;
        return response()->json(['path' => $path]);
    }

    public function downloadPDF(Request $request,$path)
    {
        $filePath = storage_path('app/public/temp/' . $path);
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

}
