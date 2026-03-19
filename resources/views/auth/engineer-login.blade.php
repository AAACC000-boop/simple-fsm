@extends('layouts.app')

@section('title', '工程师登录')

@section('content')
<div class="card" style="max-width: 400px; margin: 100px auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">工程师登录</h2>
    <form method="POST" action="{{ route('engineer.login') }}">
        @csrf
        <div class="form-group">
            <label for="username">用户名</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required>
        </div>
        <div class="form-group">
            <label for="password">密码</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">登录</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        <a href="{{ route('admin.login') }}">管理员登录</a>
    </p>
</div>
@endsection
