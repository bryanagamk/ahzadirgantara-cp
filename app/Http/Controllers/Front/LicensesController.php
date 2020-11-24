<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Approval;

class LicensesController extends Controller
{
    private $title = 'Licenses';
    private $idh = 'licenses';

    public function index()
    {
        $licenses = Approval::with('detail')->get();

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'licenses' => $licenses,
        ];

        return view('front.pages.licenses.index', $data);
    }
}
