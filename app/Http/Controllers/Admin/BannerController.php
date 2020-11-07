<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    private $title = 'Data Banner';
    private $subtitle = 'Data Banner';
    private $app = 'master';
    private $idh = 'data-banner';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.banner.index', $data);
    }

    public function get_datatable()
    {
        $model = Banner::select([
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

        return view('admin.pages.banner.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'banner',
            'img',
            'index'
        ]);
        // dd($request->all());
        Validator::make($object, [
            'banner' => 'required',
            'img' => 'required',
            'index' => 'required',
        ])->validate();

        $filename = '';
        $guid = Str::uuid();
        if ($request->file('img')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('img'),
                    'images/banner',
                    $guid,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'img' => 'Terjadi kesalahan ketika menyimpan banner'
                ])->withInput($request->all());
            }
        }

        Banner::create([
            'guid_banner' => $guid,
            'banner' => $request->banner,
            'img' => $filename,
            'index' => $request->index,
        ]);

        return redirect()->route('admin.banner.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Banner::where('guid_banner', $id)->first()) {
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
        $result = Banner::where('guid_banner', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.banner.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'banner',
            'img',
            'index'
        ]);

        Validator::make($object, [
            'banner' => 'required',
            'index' => 'required',
        ])->validate();

        $model = Banner::where('guid_banner', $id)->first();
        if ($request->file('img')) {
            FileHelper::delete('images/banner/' . $model->img);
            try {
                $model->img = FileHelper::upload(
                    $request->file('img'),
                    'images/banner',
                    $model->guid_banner,
                    null,
                    1080
                );
            } catch (\Throwable $th) {
                return redirect()->back()->withErrors([
                    'img' => 'Terjadi kesalahan ketika menyimpan banner'
                ])->withInput($request->all());
            }
        }
        $model->banner = $request->banner;
        $model->index = $request->index;
        $model->save();

        return redirect()->route('admin.banner.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Banner::where('guid_banner', $request->id)->first();
            FileHelper::delete('images/banner/' . $model->img);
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
