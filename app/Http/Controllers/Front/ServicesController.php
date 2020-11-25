<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    private $title = 'Services';
    private $idh = 'services';

    public function index(Request $request)
    {
        $service = Service::get();

        $selected = $request->get('section') ? $request->get('section') : '-';

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'service' => $service,
            'selected' => $selected,
        ];

        return view('front.pages.services.index', $data);
    }
}
