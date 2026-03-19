@extends('layouts.app')

@section('title', '仪表盘')

@section('content')
<h2 style="margin-bottom: 20px;">管理员仪表盘</h2>

<div class="stats">
    <div class="stat-card">
        <h3>{{ $customerCount }}</h3>
        <p>客户总数</p>
    </div>
    <div class="stat-card">
        <h3>{{ $engineerCount }}</h3>
        <p>工程师总数</p>
    </div>
    <div class="stat-card">
        <h3>{{ $pendingCount }}</h3>
        <p>待接单</p>
    </div>
    <div class="stat-card">
        <h3>{{ $processingCount }}</h3>
        <p>处理中</p>
    </div>
    <div class="stat-card">
        <h3>{{ $completedCount }}</h3>
        <p>已完成</p>
    </div>
</div>

<div class="card">
    <h3>快速操作</h3>
    <div class="actions">
        <a href="{{ route('admin.customers.create') }}" class="btn">添加客户</a>
        <a href="{{ route('admin.engineers.create') }}" class="btn">添加工程师</a>
        <a href="{{ route('admin.work-orders.create') }}" class="btn">创建工单</a>
    </div>
</div>
@endsection
