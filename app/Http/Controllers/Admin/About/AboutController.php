<?php

namespace App\Http\Controllers\Admin\About;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class AboutController extends Controller
{
    private $title = 'Tentang Kami';
    private $subtitle = 'Data tentang kami';
    private $app = 'master';
    private $idh = 'tentang-kami/tentang';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.about.index', $data);
    }

    public function get_datatable()
    {
        $model = About::select([
            '*',
        ])->oldest();
        $dt = DataTables::of($model);

        return $dt->make(true);
    }

    public function edit($id)
    {
        $result = About::where('guid_about', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.about.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'about',
        ]);

        Validator::make($object, [
            'about' => 'required',
        ])->validate();

        $model = About::where('guid_about', $id)->first();
        $model->about = $request->about;
        $model->save();

        return redirect()->route('admin.about.index', ['update_status' => 'success']);
    }
}
