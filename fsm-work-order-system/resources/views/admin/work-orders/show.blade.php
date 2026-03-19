@extends('layouts.app')

@section('title', '工单详情 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 工单详情</h1>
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
        <h2 class="card-title">工单信息</h2>
        <a href="{{ route('admin.work-orders.index') }}" class="btn btn-secondary">返回</a>
    </div>
    <div class="detail-row">
        <div class="detail-label">工单标题</div>
        <div class="detail-value">{{ $workOrder->title }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工单内容</div>
        <div class="detail-value">{{ $workOrder->content }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">客户名称</div>
        <div class="detail-value">{{ $workOrder->customer->name ?? '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">客户位置</div>
        <div class="detail-value">{{ $workOrder->customer->location ?? '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">所需等级</div>
        <div class="detail-value">{{ $workOrder->required_level }}级工程师</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工单状态</div>
        <div class="detail-value">
            @if($workOrder->status === 'pending')
                <span class="status-badge status-pending">待接单</span>
            @elseif($workOrder->status === 'processing')
                <span class="status-badge status-processing">处理中</span>
            @else
                <span class="status-badge status-completed">已完成</span>
            @endif
        </div>
    </div>
    <div class="detail-row">
        <div class="detail-label">创建时间</div>
        <div class="detail-value">{{ $workOrder->created_at->format('Y-m-d H:i:s') }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">工程师信息</h2>
    </div>
    @if($workOrder->engineer)
    <div class="detail-row">
        <div class="detail-label">工程师姓名</div>
        <div class="detail-value">{{ $workOrder->engineer->name }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工程师等级</div>
        <div class="detail-value">{{ $workOrder->engineer->level }}级</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">联系方式</div>
        <div class="detail-value">{{ $workOrder->engineer->contact_phone }}</div>
    </div>
    @else
    <div class="detail-row">
        <div class="detail-value">暂未分配工程师</div>
    </div>
    @endif
</div>

@if($workOrder->status === 'completed')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">完成信息</h2>
    </div>
    <div class="detail-row">
        <div class="detail-label">处理方案</div>
        <div class="detail-value">{{ $workOrder->solution ?? '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">开始时间</div>
        <div class="detail-value">{{ $workOrder->started_at ? $workOrder->started_at->format('Y-m-d H:i:s') : '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">完成时间</div>
        <div class="detail-value">{{ $workOrder->completed_at ? $workOrder->completed_at->format('Y-m-d H:i:s') : '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工作用时</div>
        <div class="detail-value">
            @if($workOrder->work_duration)
                {{ floor($workOrder->work_duration / 60) }}小时{{ $workOrder->work_duration % 60 }}分钟
            @else
                -
            @endif
        </div>
    </div>
</div>
@endif
@endsection
