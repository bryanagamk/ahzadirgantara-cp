<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Tools;
use Illuminate\Http\Request;

class FacilitiesController extends Controller
{
    private $title = 'Facilities';
    private $idh = 'facilities';

    public function index(Request $request)
    {
        $facilities = Facility::get();
        $tools = Tools::get();

        $selected = $request->get('section') ? $request->get('section') : '-';

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'facilities' => $facilities,
            'tools' => $tools,
            'selected' => $selected,
        ];

        return view('front.pages.facilities.index', $data);
    }
}
