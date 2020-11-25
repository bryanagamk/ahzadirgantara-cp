<?php

namespace App\Http\Controllers\Admin\About;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Objective;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ObjectiveController extends Controller
{
    private $title = 'Tujuan';
    private $subtitle = 'Data tujuan perusahaan';
    private $app = 'about';
    private $idh = 'tentang-kami/objective';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.about-objective.index', $data);
    }

    public function get_datatable()
    {
        $model = Objective::select([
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

        return view('admin.pages.about-objective.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'content',
        ]);

        Validator::make($object, [
            'content' => 'required',
        ])->validate();

        Objective::create([
            'guid_objective' => Str::uuid(),
            'content' => $request->content,
        ]);

        return redirect()->route('admin.objective.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Objective::where('guid_objective', $id)->first()) {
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
        $result = Objective::where('guid_objective', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.about-objective.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'content',
        ]);

        Validator::make($object, [
            'content' => 'required',
        ])->validate();

        $model = Objective::where('guid_objective', $id)->first();
        $model->content = $request->content;
        $model->save();

        return redirect()->route('admin.objective.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Objective::where('guid_objective', $request->id)->first();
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
