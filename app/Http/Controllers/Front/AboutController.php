<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Objective;
use App\Models\Values;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    private $title = 'About';
    private $idh = 'about';

    public function index(Request $request)
    {
        $about = About::get();
        $values = Values::get();
        $vission = VisionMission::where('type', 'Visi')->first();
        $mission = VisionMission::where('type', 'Misi')->get();
        $objective = Objective::get();

        $selected = $request->get('section') ? $request->get('section') : '-';

        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'about' => $about,
            'values' => $values,
            'vission' => $vission,
            'mission' => $mission,
            'objective' => $objective,
            'selected' => $selected,
        ];

        return view('front.pages.about.index', $data);
    }
}
