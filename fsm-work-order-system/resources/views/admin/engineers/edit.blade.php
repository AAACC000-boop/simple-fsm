@extends('layouts.app')

@section('title', '编辑工程师 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 编辑工程师</h1>
        <div class="nav">
            <a href="{{ route('admin.dashboard') }}">首页</a>
            <a href="{{ route('admin.customers.index') }}">客户管理</a>
            <a href="{{ route('admin.engineers.index') }}">工程师管理</a>
            <a href="{{ route('admin.work-orders.index') }}">工单管理</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; padding: 8px 16px;">退出登录</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">编辑工程师</h2>
    </div>
    <form method="POST" action="{{ route('admin.engineers.update', $engineer->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">姓名 <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $engineer->name) }}">
        </div>
        <div class="form-group">
            <label for="level">等级 <span style="color: red;">*</span></label>
            <select id="level" name="level" class="form-control" required>
                <option value="">请选择等级</option>
                @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('level', $engineer->level) == $i ? 'selected' : '' }}>{{ $i }}级工程师</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="contact_phone">联系方式 <span style="color: red;">*</span></label>
            <input type="text" id="contact_phone" name="contact_phone" class="form-control" required value="{{ old('contact_phone', $engineer->contact_phone) }}">
        </div>
        <div class="form-group">
            <label for="username">账号 <span style="color: red;">*</span></label>
            <input type="text" id="username" name="username" class="form-control" required value="{{ old('username', $engineer->username) }}">
        </div>
        <div class="form-group">
            <label for="password">密码</label>
            <input type="password" id="password" name="password" class="form-control" minlength="6">
            <small style="color: #666;">不填写则不修改密码，至少6位字符</small>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">保存</button>
            <a href="{{ route('admin.engineers.index') }}" class="btn btn-secondary">返回</a>
        </div>
    </form>
</div>
@endsection
