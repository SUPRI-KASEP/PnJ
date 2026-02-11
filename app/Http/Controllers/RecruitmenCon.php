<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecruitmenCon extends Controller
{
    public function index() {
        return view('recruitment.home');
    }
}
