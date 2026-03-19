@extends('layouts.app')

@section('title', '编辑客户 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 编辑客户</h1>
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
        <h2 class="card-title">编辑客户</h2>
    </div>
    <form method="POST" action="{{ route('admin.customers.update', $customer->id) }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">客户名称 <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" class="form-control" required value="{{ old('name', $customer->name) }}">
        </div>
        <div class="form-group">
            <label for="location">地理位置 <span style="color: red;">*</span></label>
            <input type="text" id="location" name="location" class="form-control" required value="{{ old('location', $customer->location) }}">
        </div>
        <div class="form-group">
            <label for="contact_person">联系人 <span style="color: red;">*</span></label>
            <input type="text" id="contact_person" name="contact_person" class="form-control" required value="{{ old('contact_person', $customer->contact_person) }}">
        </div>
        <div class="form-group">
            <label for="contact_phone">联系方式 <span style="color: red;">*</span></label>
            <input type="text" id="contact_phone" name="contact_phone" class="form-control" required value="{{ old('contact_phone', $customer->contact_phone) }}">
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">保存</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">返回</a>
        </div>
    </form>
</div>
@endsection
