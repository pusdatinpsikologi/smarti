<?php

namespace App\Http\Controllers;

use App\Imports\ARImport;
use App\Imports\BDImport;
use App\Imports\BSImport;
use App\Imports\BVImport;
use App\Imports\CRImport;
use App\Imports\DPImport;
use App\Imports\FAImport;
use App\Imports\HLImport;
use App\Imports\IFImport;
use App\Imports\ManagingImport;
use App\Imports\ManualWorkImport;
use App\Imports\MechanicalImport;
use App\Imports\NatureOutdoor;
use App\Imports\PersonalServiceImport;
use App\Imports\QualityControlImport;
use App\Imports\ScienceImport;
use App\Imports\SocialFacilitatingImport;
use App\Imports\SocialScienceImport;
use App\Models\NatureOutdoorNorms;
use Maatwebsite\Excel\Facades\Excel;

class ARController extends Controller
{
    public function import()
    {
        Excel::import(new SocialScienceImport(), 'AR.xlsx');
        return redirect('/')->with('success', 'donee');
    }
}
