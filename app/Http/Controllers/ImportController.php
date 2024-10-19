<?php

namespace App\Http\Controllers;

use App\Imports\BulkImport;
use App\Imports\LiteratureImport;
use App\Imports\QuestionCategoryImport;
use App\Imports\QuestionImport;
use App\Models\QuestionCategory;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        Excel::import(new QuestionCategoryImport(), 'question-category.xlsx');
        Excel::import(new LiteratureImport(), 'literature.xlsx');
        Excel::import(new QuestionImport(), 'questions.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
