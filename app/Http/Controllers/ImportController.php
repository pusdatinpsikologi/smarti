<?php

namespace App\Http\Controllers;

use App\Imports\ScaleImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        Excel::import(new ScaleImport(), 'intelligence-categories.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
