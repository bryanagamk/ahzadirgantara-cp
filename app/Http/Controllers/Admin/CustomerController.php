<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    private $title = 'Data Pelanggan';
    private $subtitle = 'Data Pelanggan';
    private $app = 'master';
    private $idh = 'data-pelanggan';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.customer.index', $data);
    }

    public function get_datatable()
    {
        $model = Customer::select([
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

        return view('admin.pages.customer.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'logo',
        ]);

        Validator::make($object, [
            'name' => 'required|unique:tbl_customer',
            'logo' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('logo')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('logo'),
                    'images/customer',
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

        Customer::create([
            'guid_customer' => Str::uuid(),
            'name' => $request->name,
            'logo' => $filename,
        ]);

        return redirect()->route('admin.customer.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Customer::where('guid_customer', $id)->first()) {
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
        $result = Customer::where('guid_customer', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.customer.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'logo',
        ]);

        Validator::make($object, [
            'name' => 'required',
        ])->validate();

        $model = Customer::where('guid_customer', $id)->first();
        if ($request->file('logo')) {
            FileHelper::delete('images/customer/' . $model->logo);
            try {
                $model->logo = FileHelper::upload(
                    $request->file('logo'),
                    'images/customer',
                    $model->guid_customer,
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

        return redirect()->route('admin.customer.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Customer::where('guid_customer', $request->id)->first();
            FileHelper::delete('images/customer/' . $model->logo);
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
