<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class PortfolioController extends Controller
{
    private $title = 'Data Portofolio';
    private $subtitle = 'Data Portofolio';
    private $app = 'master';
    private $idh = 'data-portofolio';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.portfolio.index', $data);
    }

    public function get_datatable()
    {
        $model = Portfolio::with('tags')->select([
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

        return view('admin.pages.portfolio.insert', $data);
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
                    'images/portfolio',
                    $guid,
                    1080,
                    null
                );
                $thumbnail = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/portfolio',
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

        $portofolio = Portfolio::create([
            'guid_portfolio' => $guid,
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

        return redirect()->route('admin.portfolio.index', ['input_status' => 'success']);
    }

    public function show($id)
    {
        if ($res = Portfolio::where('guid_portfolio', $id)->first()) {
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
        $result = Portfolio::with('tags')->where('guid_portfolio', $id)->first();

        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.portfolio.edit', $data);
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

        $portfolio = Portfolio::where('guid_portfolio', $id)->first();
        if ($request->file('thumbnail')) {
            FileHelper::delete('images/portfolio/'.$portfolio->thumbnail);
            FileHelper::delete('images/portfolio/'.$portfolio->image);
            try {
                $portfolio->thumbnail = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/portfolio',
                    $portfolio->guid_portfolio.'-thumb',
                    256,
                    null
                );
                $portfolio->image = FileHelper::upload(
                    $request->file('thumbnail'),
                    'images/portfolio',
                    $portfolio->guid_portfolio,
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
        $portfolio->title = $request->title;
        $portfolio->subtitle = $request->subtitle;
        $portfolio->content = $request->content;
        $portfolio->slug = Str::slug($request->title.'-'.$request->subtitle);
        if ($request->tags != ''){
            $portfolio->syncTags(explode(',',$request->tags));
        }
        $portfolio->save();

        return redirect()->route('admin.portfolio.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $model = Portfolio::where('guid_portfolio', $request->id)->first();
            FileHelper::delete('images/portfolio/'.$model->thumbnail);
            FileHelper::delete('images/portfolio/'.$model->image);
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
