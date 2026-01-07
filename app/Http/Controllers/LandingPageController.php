<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /**
     * Display the landing page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('landing.index');
    }

    /**
     * Display the features page.
     *
     * @return \Illuminate\Http\Response
     */
    public function features()
    {
        return view('landing.features');
    }

    /**
     * Display the business solutions page.
     *
     * @return \Illuminate\Http\Response
     */
    public function businessSolutions()
    {
        return view('landing.business-solutions');
    }

    /**
     * Display the FAQ page.
     *
     * @return \Illuminate\Http\Response
     */
    public function faq()
    {
        return view('landing.faq');
    }

    /**
     * Display the about page.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        return view('landing.about');
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\Http\Response
     */
    public function contact()
    {
        return view('landing.contact');
    }

    /**
     * Display the privacy policy page.
     *
     * @return \Illuminate\Http\Response
     */
    public function privacy()
    {
        return view('landing.privacy');
    }

    /**
     * Display the terms and conditions page.
     *
     * @return \Illuminate\Http\Response
     */
    public function terms()
    {
        return view('landing.terms');
    }

    /**
     * Display the cookie settings page.
     *
     * @return \Illuminate\Http\Response
     */
    public function cookie()
    {
        return view('landing.cookie');
    }
}

