@extends('layouts.app')

@section('title', '仪表盘')

@section('content')
<h2 style="margin-bottom: 20px;">工程师仪表盘</h2>

<div class="stats">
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
    <h3>欢迎，{{ session('engineer_name') }}</h3>
    <p>您的工程师等级：{{ session('engineer_level') }}级</p>
    <div class="actions">
        <a href="{{ route('engineer.work-orders.index') }}" class="btn">查看我的工单</a>
    </div>
</div>
@endsection
