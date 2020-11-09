<?php

namespace App\Http\Controllers\Admin\About;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\LiningBusiness;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class LiningBusinessController extends Controller
{
    private $title = 'Lapisan Bisnis';
    private $subtitle = 'Informasi lapisan bisnis perusahaan';
    private $app = 'master';
    private $idh = 'tentang-kami/lapisan-bisnis';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.about-lining.index', $data);
    }

    public function get_datatable()
    {
        $model = LiningBusiness::select([
            '*',
        ])->oldest();
        $dt = DataTables::of($model);

        return $dt->make(true);
    }

    public function edit($id)
    {
        $result = LiningBusiness::where('guid_lining', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.about-lining.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'lining',
        ]);

        Validator::make($object, [
            'lining' => 'required',
        ])->validate();

        $model = LiningBusiness::where('guid_lining', $id)->first();
        $model->lining = $request->lining;
        $model->save();

        return redirect()->route('admin.about-lining.index', ['update_status' => 'success']);
    }
}
