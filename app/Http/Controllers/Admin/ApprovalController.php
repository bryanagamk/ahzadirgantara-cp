<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ApprovalController extends Controller
{
    private $title = 'Data Persetujuan';
    private $subtitle = 'Data Persetujuan';
    private $app = 'license';
    private $idh = 'data-persetujuan';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.approval.index', $data);
    }

    public function get_datatable()
    {
        $model = Approval::select([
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

        return view('admin.pages.approval.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'file',
        ]);

        Validator::make($object, [
            'name' => 'required',
            'file' => 'required',
        ])->validate();

        // dd($object);

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('file')) {
            try {
                $filename = FileHelper::rawUpload(
                    $request->file('file'),
                    'files/approval',
                    $guid
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'file' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }

        Approval::create([
            'guid_approval' => Str::uuid(),
            'name' => $request->name,
            'file' => $filename,
        ]);

        return redirect()->route('admin.approval.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Approval::where('guid_approval', $id)->first()) {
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
        $result = Approval::where('guid_approval', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.approval.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'file',
        ]);

        Validator::make($object, [
            'name' => 'required',
        ])->validate();

        $model = Approval::where('guid_approval', $id)->first();
        if ($request->file('file')) {
            FileHelper::delete('files/approval/' . $model->file);
            try {
                $model->file = FileHelper::rawUpload(
                    $request->file('file'),
                    'files/approval',
                    $model->guid_approval
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'file' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }
        $model->name = $request->name;
        $model->save();

        return redirect()->route('admin.approval.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Approval::where('guid_approval', $request->id)->first();
            FileHelper::delete('files/approval/' . $model->file);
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
