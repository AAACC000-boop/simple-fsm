@extends('layouts.app')

@section('title', '登录 - FSM工单管理系统')

@section('content')
<div class="login-container">
    <div class="login-box">
        <h2 class="login-title">FSM工单管理系统</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>登录角色</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="role" value="admin" checked>
                        管理员
                    </label>
                    <label>
                        <input type="radio" name="role" value="engineer">
                        工程师
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="username">账号</label>
                <input type="text" id="username" name="username" class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">密码</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">登录</button>
        </form>
        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px; font-size: 12px; color: #666;">
            <p><strong>默认管理员账号：</strong></p>
            <p>账号：admin</p>
            <p>密码：admin123</p>
        </div>
    </div>
</div>
@endsection
