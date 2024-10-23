<?php

namespace App\Http\Controllers;

use App\Imports\LiteratureImport;
use App\Imports\MeasuringImport;
use App\Imports\QuestionCategoryImport;
use App\Imports\QuestionImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        Excel::import(new QuestionCategoryImport(), 'question-category.xlsx');
        Excel::import(new LiteratureImport(), 'literature.xlsx');
        Excel::import(new QuestionImport(), 'questions.xlsx');
        Excel::import(new MeasuringImport(), 'measuring_instruments.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
