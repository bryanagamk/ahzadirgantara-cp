<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class FacilityController extends Controller
{
    private $title = 'Data Fasilitas';
    private $subtitle = 'Data Fasilitas';
    private $app = 'facilities';
    private $idh = 'data-fasilitas';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.facility.index', $data);
    }

    public function get_datatable()
    {
        $model = Facility::select([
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

        return view('admin.pages.facility.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'image',
        ]);

        Validator::make($object, [
            'name' => 'required',
            'image' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('image')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('image'),
                    'images/facility',
                    $guid,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'img' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }

        Facility::create([
            'guid_facility' => Str::uuid(),
            'name' => $request->name,
            'image' => $filename,
        ]);

        return redirect()->route('admin.facility.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Facility::where('guid_facility', $id)->first()) {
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
        $result = Facility::where('guid_facility', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.facility.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'image',
        ]);

        Validator::make($object, [
            'name' => 'required',
        ])->validate();

        $model = Facility::where('guid_facility', $id)->first();
        if ($request->file('image')) {
            FileHelper::delete('images/facility/' . $model->image);
            try {
                $model->image = FileHelper::upload(
                    $request->file('image'),
                    'images/facility',
                    $model->guid_facility,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'img' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }
        $model->name = $request->name;
        $model->save();

        return redirect()->route('admin.facility.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Facility::where('guid_facility', $request->id)->first();
            FileHelper::delete('images/facility/' . $model->image);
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
