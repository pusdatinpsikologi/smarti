<?php

namespace App\Http\Controllers;

use App\Imports\CompanyScheduledTestImport;
use App\Imports\LiteratureImport;
use App\Imports\MeasuringImport;
use App\Imports\Projects;
use App\Imports\QuestionCategoryImport;
use App\Imports\QuestionImport;
use App\Imports\SubtestImport;
use App\Imports\TestImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import()
    {
        // Excel::import(new QuestionCategoryImport(), 'question-category.xlsx');
        // Excel::import(new LiteratureImport(), 'literature.xlsx');
        // Excel::import(new QuestionImport(), 'questions.xlsx');
        // Excel::import(new MeasuringImport(), 'measuring_instruments.xlsx');
        // Excel::import(new SubtestImport(), 'subtests.xlsx');
        // Excel::import(new TestImport(), 'tests.xlsx');
        // Excel::import(new Projects(), 'projects.xlsx');
        Excel::import(new CompanyScheduledTestImport(), 'company_scheduled_tests.xlsx');
        return redirect('/')->with('success', 'Data import berhasil');
    }
}
