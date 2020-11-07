<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\Reinvent;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
        ]);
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
            'icon'
        ]);

        Validator::make($object, [
            'service' => 'required|unique:tbl_service',
            'desc' => 'required',
            'icon' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('icon')) {
            try {
                $filename = Reinvent::upload(
                    $request->file('icon'),
                    'images/service',
                    $guid,
                    512,
                    512
                );
            } catch (\Throwable $th) {
                dd($th);
                return redirect()->back()->withErrors([
                    'icon' => 'Terjadi kesalahan ketika menyimpan file icon'
                ])->withInput($request->all());
            }
        }

        Service::create([
            'guid_service' => $guid,
            'service' => $request->service,
            'desc' => $request->desc,
            'icon' => $filename,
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
            'icon'
        ]);

        Validator::make($object, [
            'service' => 'required',
            'desc' => 'required',
        ])->validate();

        $service = Service::where('guid_service', $id)->first();
        if ($request->file('icon')) {
            Reinvent::delete('images/service/'.$service->icon);
            try {
                $service->icon = Reinvent::upload(
                    $request->file('icon'),
                    'images/service',
                    $service->guid_service,
                    512,
                    512
                );
            } catch (\Throwable $th) {
                dd($th);
                return redirect()->back()->withErrors([
                    'icon' => 'Terjadi kesalahan ketika menyimpan file icon'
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
            Reinvent::delete('images/service/'.$service->icon);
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
