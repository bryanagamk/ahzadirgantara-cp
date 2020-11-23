<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    private $title = 'Data Layanan';
    private $subtitle = 'Data Layanan';
    private $app = 'master';
    private $idh = 'data-layanan';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.service.index', $data);
    }

    public function get_datatable()
    {
        $model = Service::select([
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

        return view('admin.pages.service.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'service',
            'desc',
            'image'
        ]);

        Validator::make($object, [
            'service' => 'required|unique:tbl_service',
            'desc' => 'required',
            'image' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('image')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('image'),
                    'images/service',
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

        Service::create([
            'guid_service' => Str::uuid(),
            'service' => $request->service,
            'desc' => $request->desc,
            'image' => $filename
        ]);

        return redirect()->route('admin.service.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Service::where('guid_service', $id)->first()) {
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
        $result = Service::where('guid_service', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.service.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'service',
            'desc',
        ]);

        Validator::make($object, [
            'service' => 'required',
            'desc' => 'required',
        ])->validate();

        $service = Service::where('guid_service', $id)->first();
        if ($request->file('image')) {
            FileHelper::delete('images/service/' . $service->image);
            try {
                $service->image = FileHelper::upload(
                    $request->file('image'),
                    'images/service',
                    $service->guid_service,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'img' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }
        $service->service = $request->service;
        $service->desc = $request->desc;
        $service->save();

        return redirect()->route('admin.service.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $service = Service::where('guid_service', $request->id)->first();
            FileHelper::delete('images/service/' . $service->image);
            if ($service->delete()) {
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
