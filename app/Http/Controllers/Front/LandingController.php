<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Why;

class LandingController extends Controller
{
    private $title = '';
    private $idh = 'landing';

    public function index()
    {
        $service = Service::orderBy('id_service', 'asc')->get();
        $why = Why::get();
        $customer = Customer::get();

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'service' => $service,
            'why' => $why,
            'customer' => $customer,
        ];

        return view('front.pages.landing.index', $data);
    }
}
