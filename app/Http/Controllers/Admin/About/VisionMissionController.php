<?php

namespace App\Http\Controllers\Admin\About;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class VisionMissionController extends Controller
{
    private $title = 'Visi dan Misi';
    private $subtitle = 'Data visi dan misi perusahaan';
    private $app = 'master';
    private $idh = 'tentang-kami/visi-misi';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.about-vms.index', $data);
    }

    public function get_datatable()
    {
        $model = VisionMission::select([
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

        return view('admin.pages.about-vms.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'type',
            'content',
        ]);

        Validator::make($object, [
            'type' => 'required',
            'content' => 'required',
        ])->validate();

        VisionMission::create([
            'guid_vms' => Str::uuid(),
            'type' => $request->type==0?"Visi":"Misi",
            'content' => $request->content,
        ]);

        return redirect()->route('admin.about-vms.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = VisionMission::where('guid_vms', $id)->first()) {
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
        $result = VisionMission::where('guid_vms', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.about-vms.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'type',
            'content',
        ]);

        Validator::make($object, [
            'type' => 'required',
            'content' => 'required',
        ])->validate();

        $model = VisionMission::where('guid_vms', $id)->first();
        $model->type = $request->type==0?"Visi":"Misi";
        $model->content = $request->content;
        $model->save();

        return redirect()->route('admin.about-vms.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = VisionMission::where('guid_vms', $request->id)->first();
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
