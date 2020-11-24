<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Approval;
use App\Models\DetailApproval;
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
        ]);

        Validator::make($object, [
            'name' => 'required',
        ])->validate();

        Approval::create([
            'guid_approval' => Str::uuid(),
            'name' => $request->name,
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
        ]);

        Validator::make($object, [
            'name' => 'required',
        ])->validate();

        $model = Approval::where('guid_approval', $id)->first();
        $model->name = $request->name;
        $model->save();

        return redirect()->route('admin.approval.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Approval::where('guid_approval', $request->id)->first();
            $detail = DetailApproval::where('id_approval', $model->id_approval)->get();
            foreach ($detail as $item) {
                FileHelper::delete('images/approval/' . $item->image);
                DetailApproval::where('id_detail_approval', $item->id_detail_approval)->delete();
            }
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

    public function image($id)
    {
        $result = Approval::where('guid_approval', $id)->first();
        $images = DetailApproval::where('id_approval', $result->id_approval)->orderBy('index', 'asc')->get();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
                'images' => $images
            ];

            return view('admin.pages.approval.image', $data);
        }

        return redirect()->back();
    }

    public function imagePost(Request $request, $id)
    {
        $object = $request->only([
            'image',
            'index'
        ]);

        Validator::make($object, [
            'image' => 'required',
            'index' => 'required',
        ])->validate();

        $approval = Approval::where('guid_approval', $id)->first();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('image')) {
            try {
                $filename = FileHelper::rawUpload(
                    $request->file('image'),
                    'images/approval',
                    $guid
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'file' => 'Terjadi kesalahan ketika menyimpan data'
                ])->withInput($request->all());
            }
        }

        DetailApproval::create([
            'guid_detail_approval' => Str::uuid(),
            'id_approval' => $approval->id_approval,
            'index' => $request->index,
            'image' => $filename,
        ]);

        return redirect()->route('admin.approval.image', ['id' => $id]);
    }

    public function imageUpdate(Request $request, $id, $detail)
    {
        $object = $request->only([
            'index',
        ]);

        Validator::make($object, [
            'index' => 'required',
        ])->validate();

        $model = DetailApproval::where('guid_detail_approval', $detail)->first();
        $model->index = $request->index;
        $model->save();

        return response()->json([
            'status' => 200
        ]);
    }

    public function imageDelete(Request $request, $id, $detail)
    {
        $object = $request->only([
            'index',
        ]);

        Validator::make($object, [
            'index' => 'required',
        ])->validate();

        $model = DetailApproval::where('guid_detail_approval', $detail)->first();
        FileHelper::delete('images/approval/' . $model->image);
        $model->delete();

        return response()->json([
            'status' => 200
        ]);
    }
}
