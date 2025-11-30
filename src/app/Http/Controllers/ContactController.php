<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    //
    public function index()
    {
        return view('index');
    }

    public function confirm(ContactRequest $request)
    {
        $tel = $request->tel1 . $request->tel2 . $request->tel3;

        $contact = [
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'tel' => $tel,
            'address' => $request->address,
            'building' => $request->building,
            'category' => $request->category,
            'detail' => $request->detail,
        ];
        return view('confirm', compact('contact'));
    }

    public function store(ContactRequest $request)
    {
        $tel = $request->tel1 . $request->tel2 . $request->tel3;

        $contact = [
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'tel' => $tel,
            'address' => $request->address,
            'building' => $request->building,
            'category' => $request->category,
            'detail' => $request->detail,
        ];
        Contact::create($contact);
        return view('thanks');
    }

    public function admin()
    {
        $contacts = Contact::simplePaginate(7);

        return view('admin', compact('contacts'));
    }

    // public function admin()
    // {
    //     return view('admin');
    // }
}
