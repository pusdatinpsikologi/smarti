<?php

namespace App\Http\Controllers;

use App\Imports\BulkImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        Excel::import(new BulkImport(), 'bulk.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
