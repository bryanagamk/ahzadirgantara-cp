<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ExperienceController extends Controller
{
    private $title = 'Data Pengalaman';
    private $subtitle = 'Data Pengalaman';
    private $app = 'master';
    private $idh = 'data-pengalaman/pengalaman';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.experience.index', $data);
    }

    public function get_datatable()
    {
        $model = Experience::with('tags')->select([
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

        return view('admin.pages.experience.insert', $data);
    }

    public function store(Request $request)
    {
        $object = $request->only([
            'title',
            'subtitle',
            'content',
            'thumbnail',
        ]);

        Validator::make($object, [
            'title' => 'required',
            'subtitle' => 'required',
            'thumbnail' => 'required',
        ])->validate();

        $filename = ''; $thumbnail = '';
        $guid = Str::uuid();
        if ($request->file('thumbnail')) {
            try {
                $filename = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/experience',
                    $guid,
                    1080,
                    null
                );
                $thumbnail = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/experience',
                    $guid.'-thumb',
                    256,
                    null
                );
            } catch (\Throwable $th) {
                dd($th);
                return redirect()->back()->withErrors([
                    'thumbnail' => 'Terjadi kesalahan ketika menyimpan file thumbnail'
                ])->withInput($request->all());
            }
        }

        $portofolio = Experience::create([
            'guid_experience' => $guid,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'content' => $request->content,
            'thumbnail' => $thumbnail,
            'image' => $filename,
            'slug' => Str::slug($request->title.'-'.$request->subtitle),
        ]);
        if ($request->tags != ''){
            $portofolio->attachTags(explode(',',$request->tags));
        }

        return redirect()->route('admin.experience.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Experience::where('guid_experience', $id)->first()) {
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
        $result = Experience::with('tags')->where('guid_experience', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.experience.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'title',
            'subtitle',
            'content',
            'thumbnail',
        ]);

        Validator::make($object, [
            'title' => 'required',
            'subtitle' => 'required',
        ])->validate();

        $model = Experience::where('guid_experience', $id)->first();
        if ($request->file('thumbnail')) {
            FileHelper::delete('images/experience/'.$model->thumbnail);
            FileHelper::delete('images/experience/'.$model->image);
            try {
                $model->thumbnail = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/experience',
                    $model->guid_experience.'-thumb',
                    256,
                    null
                );
                $model->image = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/experience',
                    $model->guid_experience,
                    1080,
                    null
                );
            } catch (\Throwable $th) {
                dd($th);
                return redirect()->back()->withErrors([
                    'thumbnail' => 'Terjadi kesalahan ketika menyimpan file thumbnail'
                ])->withInput($request->all());
            }
        }
        $model->title = $request->title;
        $model->subtitle = $request->subtitle;
        $model->content = $request->content;
        $model->slug = Str::slug($request->title.'-'.$request->subtitle);
        if ($request->tags != ''){
            $model->syncTags(explode(',',$request->tags));
        }
        $model->save();

        return redirect()->route('admin.experience.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Experience::where('guid_experience', $request->id)->first();
            FileHelper::delete('images/experience/'.$model->thumbnail);
            FileHelper::delete('images/experience/'.$model->image);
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
