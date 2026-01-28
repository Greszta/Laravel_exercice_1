<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index() {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    public function contact() {
        return view('contact');
    }

    public function faq() {
        return view('faq');
    }

    public function contactSubmit(Request $request) {
        return view('contact', ['data' => $request]);
    }
}
