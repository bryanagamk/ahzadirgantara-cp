<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Reinvent\FileHelper;
use App\Http\Controllers\Controller;
use App\Models\Experience;
use Spatie\Tags\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ExperienceTagsController extends Controller
{
    private $title = 'Data Pengalaman - Tags';
    private $subtitle = 'Data Pengalaman - Tags';
    private $app = 'master';
    private $idh = 'data-pengalaman/tags';

    public function index()
    {
        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'state' => 'Index'
        ];

        return view('admin.pages.experience-tags.index', $data);
    }

    public function get_datatable()
    {
        $model = DB::table('q_taggable')
            ->where('taggable_type', Experience::class)
            ->orderBy('tag_id', 'asc');
        $dt = DataTables::of($model);

        return $dt->make(true);
    }

    public function edit($id)
    {
        $result = Tag::find($id);
        if ($result) {
            $data = [
                'app' => $this->app,
                'idh' => $this->idh,
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'state' => 'Ubah Data',
                'data' => $result,
            ];

            return view('admin.pages.experience-tags.edit', $data);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $object = $request->only([
            'tags',
        ]);

        Validator::make($object, [
            'tags' => 'required',
        ])->validate();

        $model = Tag::find($id);
        $model->name = $request->tags;
        $model->save();

        return redirect()->route('admin.experience-tags.index', ['update_status' => 'success']);
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $tags = Tag::find($request->id);
            $model = Experience::withAnyTags([$tags->name])->count();
            if ($model == 0) {
                if ($tags->delete()) {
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
