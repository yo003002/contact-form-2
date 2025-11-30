@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<div class="admin__content">
    <div class="admin__heading">
        <h2>Admin</h2>
    </div>
    <form class="search-form" action="">
        <div class="search-form__item">
            <input class="search-form__item-input" type="text" placeholder="名前やメールアドレスを入力してください">
            <select class="search-form__item-select--gender select" name="" id="">
                <option value="">性別</option>
                <option value="全て">全て</option>
                <option value="男性">男性</option>
                <option value="女性">女性</option>
                <option value="その他">その他</option>
            </select>
            <select class="search-form__item-select select" name="" id="">
                <option value="">お問い合わせの種類</option>
                <option value="商品のお届けについて">商品のお届けについて</option>
                <option value="商品の交換について">商品の交換について</option>
                <option value="商品トラブル">商品トラブル</option>
                <option value="ショップへのお問い合わせ">ショップへのお問い合わせ</option>
                <option value="その他">その他</option>
            </select>
            <input class="search-form__item-date select" type="date">
            <div class="search-form__button">
                <button class="search-form__button-submit" type="submit">検索</button>
            </div>
            <a class="search-form__button-reset" href="/admin">リセット</a>
        </div>
    </form>
    <div class="admin-table">
        <table class="admin-table__inner">
            <tr class="admin-table__row">
                <th class="admin-table__header">
                    <span class="admin-table__header-span">お名前</span>
                    <span class="admin-table__header-span">性別</span>
                    <span class="admin-table__header-span">メールアドレス</span>
                    <span class="admin-table__header-span">お問い合わせの種類</span>
                </th>
            </tr>
            <tr class="admin-table__row">
                <td class="admin-table__item">
                    @foreach ($contacts as $contact)
                    <form class="admin-form" action="">
                        <div class="admin-form__item">
                            <input class="admin-form__item-input" type="text" value="{{ $contact['last_name']}} {{ $contact['first_name'] }}">
                        </div>
                        <div class="admin-form__item-input input-gender">
                            <input class="admin-form__item-input" type="text" value="{{ $contact['gender'] }}">
                        </div>
                        <div class="admin-form__item">
                            <input class="admin-form__item-input" type="text" value="{{ $contact['email'] }}">
                        </div>
                        <div class="admin-form__item">
                            <input class="admin-form__item-input" type="text" value="{{ $contact['category'] }}">
                        </div>
                        <div class="admin-form__button">
                            <a class="admin-form__button-detail" href="">詳細</a>
                        </div>
                    </form>
                    @endforeach
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection