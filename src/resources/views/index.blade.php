@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="contact-form__content">
    <div class="contact-form__heading">
        <h2>Contact</h2>
    </div>
    <form class="form" action="/confirm" method="post">
        @csrf
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お名前</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__name--inputs beige">
                    <input type="text" name="last_name" placeholder="例: 山田">
                    <input type="text" name="first_name"
                    placeholder="例: 太郎">
                </div>
                <div class="form__error"></div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">性別</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="gender-selects">
                    <label class="gender-option"><input type="radio" name="gender" value="男性">男性</label>
                    <label class="gender-option">
                        <input type="radio" name="gender" value="女性">女性
                    </label>
                    <label class="gender-option">
                        <input type="radio" name="gender" value="その他">その他
                    </label>
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">メールアドレス</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--text beige">
                    <input type="email" name="email" placeholder="例: test@example">
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">電話番号</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__tel--inputs beige">
                    <input type="text" name="tel1" maxlength="3" placeholder="090">
                    <span class="hyphen">-</span>
                    <input type="text" name="tel2" maxlength="4" placeholder="1234">
                    <span class="hyphen">-</span>
                    <input type="text" name="tel3" maxlength="4" placeholder="5678">
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">住所</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--text beige">
                    <input type="text" name="address" placeholder="例: 東京都渋谷区千駄ヶ谷1-2-3">
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">建物名</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--text beige">
                    <input type="text" name="building" placeholder="例: 千駄ヶ谷マンション101">
                </div>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせの種類</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__input--select beige">
                <select name="category" id="">
                    <option value="">選択してください</option>
                    <option value="お届け">1. 商品のお届けについて</option>
                    <option value="交換">2. 商品の交換について</option>
                    <option value="トラブル">3. 商品トラブル</option>
                    <option value="問い合わせ">4. ショップへのお問い合わせ</option>
                    <option value="その他">5. その他</option>
                </select>
            </div>
        </div>
        <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせ内容</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__input--textarea">
                <textarea name="detail" placeholder="お問い合わせ内容を記載ください" id=""></textarea>
            </div>
        </div>
        <div class="form__button">
            <button class="form__button-submit" type="submit">確認画面</button>
        </div>
    </form>
</div>
@endsection