<?php

namespace App\Http\Controllers\Admin\About;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Values;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ValuesController extends Controller
{
    private $title = 'Nilai-Nilai Perusahaan';
    private $subtitle = 'Data nilai yang dianut perusahaan';
    private $app = 'master';
    private $idh = 'tentang-kami/nilai-perusahaan';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.about-value.index', $data);
    }

    public function get_datatable()
    {
        $model = Values::select([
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

        return view('admin.pages.about-value.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'name',
            'content',
            'logo'
        ]);

        Validator::make($object, [
            'name' => 'required',
            'content' => 'required',
            'logo' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('logo')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('logo'),
                    'images/values',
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

        Values::create([
            'guid_values' => Str::uuid(),
            'name' => $request->name,
            'content' => $request->content,
            'logo' => $filename,
        ]);

        return redirect()->route('admin.about-value.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Values::where('guid_values', $id)->first()) {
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
        $result = Values::where('guid_values', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.about-value.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'name',
            'content',
        ]);

        Validator::make($object, [
            'name' => 'required',
            'content' => 'required',
        ])->validate();

        $model = Values::where('guid_values', $id)->first();
        if ($request->file('logo')) {
            FileHelper::delete('images/values/' . $model->logo);
            try {
                $model->logo = FileHelper::upload(
                    $request->file('logo'),
                    'images/values',
                    $model->guid_values,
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
        $model->content = $request->content;
        $model->save();

        return redirect()->route('admin.about-value.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Values::where('guid_values', $request->id)->first();
            FileHelper::delete('images/values/' . $model->logo);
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
