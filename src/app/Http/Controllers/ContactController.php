<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\ContactStoreRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    //入力ページ
    public function index()
    {
        $categories = Category::all();
        return view('index', compact('categories'));
    }


    //入力ページのデータを確認ページへ
    public function confirm(ContactRequest $request)
    {
        $tel = $request->tel1 . $request->tel2 . $request->tel3;

        $category = Category::find($request->category_id);

        $contact = [
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'tel' => $tel,
            'address' => $request->address,
            'building' => $request->building,
            'category_id' => $request->category_id,
            'category' => $category ? $category->content : '',
            'detail' => $request->detail,
        ];
        return view('confirm', compact('contact'));
    }


    //確認ページのデータをＤＢに入れて、thanksページ表示
    public function store(ContactStoreRequest $request)
    {

        $contact = [
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'gender' => $request->gender,
            'email' => $request->email,
            'tel' => $request->tel,
            'address' => $request->address,
            'building' => $request->building,
            'category_id' => $request->category_id,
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
                ->orWhere('first_name', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('gender') && $request->gender !== '全て') {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->simplePaginate(7)->appends($request->query());
        return view('admin', compact('contacts'));
    }
}
