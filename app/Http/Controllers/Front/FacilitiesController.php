<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Tools;

class FacilitiesController extends Controller
{
    private $title = 'Facilities';
    private $idh = 'facilities';

    public function index()
    {
        $facilities = Facility::get();
        $tools = Tools::get();

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'facilities' => $facilities,
            'tools' => $tools,
        ];

        return view('front.pages.facilities.index', $data);
    }
}
