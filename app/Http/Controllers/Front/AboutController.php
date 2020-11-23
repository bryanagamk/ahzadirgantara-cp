<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Values;

class AboutController extends Controller
{
    private $title = 'About';
    private $idh = 'about';

    public function index()
    {
        $about = About::get();
        $values = Values::get();

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'about' => $about,
            'values' => $values,
        ];

        return view('front.pages.about.index', $data);
    }
}
