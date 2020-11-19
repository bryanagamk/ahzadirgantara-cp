<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Why;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class WhyChooseController extends Controller
{
    private $title = 'Data Kenapa Memilih';
    private $subtitle = 'Data Kenapa Memilih';
    private $app = 'master';
    private $idh = 'data-kenapa-memilih';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.why.index', $data);
    }

    public function get_datatable()
    {
        $model = Why::select([
            '*',
        ])->oldest();
        $dt = DataTables::of($model);

        return $dt->make(true);
    }

    public function create()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Tambah Data'
        ];

        return view('admin.pages.why.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'why',
            'desc',
            'icon'
        ]);

        Validator::make($object, [
            'why' => 'required|unique:tbl_why',
            'desc' => 'required',
            'icon' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('icon')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('icon'),
                    'images/why',
                    $guid,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'icon' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }

        Why::create([
            'guid_why' => $guid,
            'why' => $request->why,
            'desc' => $request->desc,
            'icon' => $filename
        ]);

        return redirect()->route('admin.why.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Why::where('guid_why', $id)->first()) {
            $data = [
                'status' => 200,
                'data' => $res,
                'msg' => 'Data ditemukan',
            ];
        } else {
            $data = [
                'status' => 500,
                'data' => '',
                'msg' => 'Data tidak ada',
            ];
        }

        return response($data);
    }

    public function edit($id)
    {
        $result = Why::where('guid_why', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.why.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'why',
            'desc',
        ]);

        Validator::make($object, [
            'why' => 'required',
            'desc' => 'required',
        ])->validate();

        $model = Why::where('guid_why', $id)->first();
        $model->why = $request->why;
        $model->desc = $request->desc;
        if ($request->file('icon')) {
            FileHelper::delete('images/why/' . $model->icon);
            try {
                $model->icon = FileHelper::upload(
                    $request->file('icon'),
                    'images/why',
                    $model->guid_why,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'icon' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }
        $model->save();

        return redirect()->route('admin.why.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Why::where('guid_why', $request->id)->first();
            FileHelper::delete('images/why/' . $model->icon);
            if ($model->delete()) {
                $data = [
                    'status' => 200,
                    'msg' => 'Data deleted successfully',
                ];
            } else {
                $data = [
                    'status' => 500,
                    'msg' => "Can't delete data",
                ];
            }
        } else {
            $data = [
                'status' => 404,
                'msg' => 'Not a post ajax request',
            ];
        }

        return response($data);
    }
}
