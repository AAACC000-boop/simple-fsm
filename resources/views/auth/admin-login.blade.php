@extends('layouts.app')

@section('title', '管理员登录')

@section('content')
<div class="card" style="max-width: 400px; margin: 100px auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">管理员登录</h2>
    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
        <div class="form-group">
            <label for="email">邮箱</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">密码</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">登录</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        <a href="{{ route('engineer.login') }}">工程师登录</a>
    </p>
</div>
@endsection
