<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contents\SEO;

class ContactController extends Controller
{
    public function index(){
        $seoContent = SEO::getContent(SEO::PAGES['CONTACT']);
        return view('pages.contact', compact('seoContent'));
    }
}
