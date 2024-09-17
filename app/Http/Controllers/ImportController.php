<?php

namespace App\Http\Controllers;

use App\Imports\QuestionImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        Excel::import(new QuestionImport(), 'questions.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
