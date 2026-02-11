<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicantCon extends Controller
{
    //
    public function index() {
        return view('applicant.home');
    }
}
