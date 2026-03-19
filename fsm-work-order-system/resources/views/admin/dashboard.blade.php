@extends('layouts.app')

@section('title', '管理后台 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 管理后台</h1>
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
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['customers'] }}</div>
        <div class="stat-label">客户总数</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['engineers'] }}</div>
        <div class="stat-label">工程师总数</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['work_orders'] }}</div>
        <div class="stat-label">工单总数</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['pending_orders'] }}</div>
        <div class="stat-label">待接单</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['processing_orders'] }}</div>
        <div class="stat-label">处理中</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['completed_orders'] }}</div>
        <div class="stat-label">已完成</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">快捷操作</h2>
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ 新增客户</a>
        <a href="{{ route('admin.engineers.create') }}" class="btn btn-primary">+ 新增工程师</a>
        <a href="{{ route('admin.work-orders.create') }}" class="btn btn-success">+ 创建工单</a>
    </div>
</div>
@endsection
