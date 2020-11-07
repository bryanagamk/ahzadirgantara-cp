<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class RecipientController extends Controller
{
    private $title = 'Data Recipient';
    private $subtitle = 'Data Recipient';
    private $app = 'utilitas';
    private $idh = 'data-penerima';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.recipient.index', $data);
    }

    public function get_datatable()
    {
        $model = Recipient::select([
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

        return view('admin.pages.recipient.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'email',
            'flag',
        ]);

        Validator::make($object, [
            'name' => 'required',
            'email' => 'required|unique:tbl_recipient',
            'flag' => 'required',
        ])->validate();

        Recipient::create([
            'guid_recipient' => Str::uuid(),
            'name' => $request->name,
            'email' => $request->email,
            'flag' => $request->flag,
        ]);

        return redirect()->route('admin.recipient.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Recipient::where('guid_recipient', $id)->first()) {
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
        $result = Recipient::where('guid_recipient', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.recipient.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'email',
            'flag',
        ]);

        Validator::make($object, [
            'name' => 'required',
            'email' => 'required',
            'flag' => 'required',
        ])->validate();

        Recipient::where('guid_recipient', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'flag' => $request->flag,
        ]);

        return redirect()->route('admin.recipient.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            if (Recipient::where('guid_recipient', $request->id)->delete()) {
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
