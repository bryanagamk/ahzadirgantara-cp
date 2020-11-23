<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private $title = 'Customers';
    private $idh = 'customers';

    public function index(Request $request)
    {
        $customers = Customer::get();

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'customers' => $customers
        ];

        return view('front.pages.customers.index', $data);
    }
}
