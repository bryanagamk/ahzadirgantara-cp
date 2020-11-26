<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CP;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    private $title = 'Contact';
    private $idh = 'contact';

    public function index()
    {
        $data = [
            'idh' => $this->idh,
            'title' => $this->title,
            'cp' => CP::get(),
        ];

        return view('front.pages.contact.index', $data);
    }

    public function mail(Request $request)
    {
        $object = $request->only([
            'name',
            'company',
            'email',
            'message'
        ]);

        Validator::make($object, [
            'name' => 'required',
            'company' => 'required',
            'email' => 'required',
            'message' => 'required',
        ])->validate();

        Message::create([
            'guid_message' => Str::uuid(),
            'name' => $request->name,
            'company' => $request->company,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return redirect()->route('front.contact.index', ['status' => 'success']);
    }

    // public function contact(Request $request)
    // {
    //     $object = $request->only([
    //         'name',
    //         'email',
    //         'message',
    //         'g-recaptcha-response'
    //     ]);

    //     Validator::make($object, [
    //         'name' => 'required',
    //         'email' => 'email:rfc,dns,spoof',
    //         'message' => 'required|max:2000',
    //         'g-recaptcha-response' => 'required|captcha'
    //     ], [
    //         'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
    //         'g-recaptcha-response.captcha' => 'Captcha error! try again later or contact site admin.',
    //     ])->validate();

    //     Message::create([
    //         'guid_message' => Str::uuid(),
    //         'name' => $object['name'],
    //         'email' => $object['email'],
    //         'message' => $object['message'],
    //     ]);

    //     $emails = Recipient::where('flag', 1)->get()->map(function($recp){
    //         return $recp->email;
    //     });

    //     if (count($emails)>0){
    //         Mail::to($emails)->send(new NewMessageFromUser($object['name'], $object['email'], $object['message']));
    //     }

    //     return redirect()->route('front.index')->with(['status' => 'success']);
    // }
}
