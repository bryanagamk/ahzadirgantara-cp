<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TeamController extends Controller
{
    private $title = 'Data Tim';
    private $subtitle = 'Data Tim';
    private $app = 'master';
    private $idh = 'data-tim';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.team.index', $data);
    }

    public function get_datatable()
    {
        $model = Team::select([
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

        return view('admin.pages.team.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'position',
            'desc',
            'photo'
        ]);

        Validator::make($object, [
            'name' => 'required|unique:tbl_team',
            'position' => 'required',
            'desc' => 'required',
            'photo' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('photo')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('photo'),
                    'images/team',
                    $guid,
                    256,
                    256
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'photo' => 'Terjadi kesalahan ketika menyimpan file foto'
                ])->withInput($request->all());
            }
        }

        Team::create([
            'guid_team' => $guid,
            'name' => $request->name,
            'position' => $request->position,
            'desc' => $request->desc,
            'photo' => $filename,
        ]);

        return redirect()->route('admin.team.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Team::where('guid_team', $id)->first()) {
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
        $result = Team::where('guid_team', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.team.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'position',
            'desc',
            'photo'
        ]);

        Validator::make($object, [
            'name' => 'required',
            'position' => 'required',
            'desc' => 'required',
        ])->validate();

        $team = Team::where('guid_team', $id)->first();
        if ($request->file('photo')) {
            FileHelper::delete('images/team/'.$team->photo);
            try {
                $team->photo = FileHelper::upload(
                    $request->file('photo'),
                    'images/team',
                    $team->guid_team,
                    256,
                    256
                );
            } catch (\Throwable $th) {
                dd($th);
                return redirect()->back()->withErrors([
                    'photo' => 'Terjadi kesalahan ketika menyimpan file foto'
                ])->withInput($request->all());
            }
        }
        $team->name = $request->name;
        $team->position = $request->position;
        $team->desc = $request->desc;
        $team->save();

        return redirect()->route('admin.team.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Team::where('guid_team', $request->id)->first();
            FileHelper::delete('images/team/'.$model->photo);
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
