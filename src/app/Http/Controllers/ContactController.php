<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    //入力ページ
    public function index()
    {
        return view('index');
    }


    //入力ページのデータを確認ページへ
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


    //確認ページのデータをＤＢに入れて、thanksページ表示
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


    //管理画面・ＤＢのデータをリスト表示
    public function admin(Request $request)
    {
        $contacts = Contact::simplePaginate(7);

        return view('admin', compact('contacts'));
    }


    //検索機能
    public function search(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('last_name', 'like', "%{$keyword}%")
                ->orWhere('first_name', 'like', "%%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('gender') && $request->gender !== '全て') {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->simplePaginate(7)->appends($request->query());
        return view('admin', compact('contacts'));
    }
}
