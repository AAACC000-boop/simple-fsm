@extends('layouts.app')

@section('title', '工单详情 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 工单详情</h1>
        <div class="nav">
            <span style="color: #bdc3c7;">欢迎，{{ session('engineer_name') }}</span>
            <a href="{{ route('engineer.work-orders.index') }}">我的工单</a>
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
        <a href="{{ route('engineer.work-orders.index') }}" class="btn btn-secondary">返回</a>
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
        <div class="detail-label">联系人</div>
        <div class="detail-value">{{ $workOrder->customer->contact_person ?? '-' }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">联系方式</div>
        <div class="detail-value">{{ $workOrder->customer->contact_phone ?? '-' }}</div>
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

@if($workOrder->status === 'pending')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">接单操作</h2>
    </div>
    <p style="margin-bottom: 15px;">该工单等待接单，请选择操作：</p>
    <div style="display: flex; gap: 10px;">
        <form method="POST" action="{{ route('engineer.work-orders.accept', $workOrder->id) }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-success">接单</button>
        </form>
        <form method="POST" action="{{ route('engineer.work-orders.reject', $workOrder->id) }}" style="display: inline;" onsubmit="return confirm('确定要拒单吗？系统会尝试分配给其他工程师。');">
            @csrf
            <button type="submit" class="btn btn-danger">拒单</button>
        </form>
    </div>
</div>
@endif

@if($workOrder->status === 'processing')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">完成工单</h2>
    </div>
    <form method="POST" action="{{ route('engineer.work-orders.complete', $workOrder->id) }}">
        @csrf
        <div class="form-group">
            <label for="solution">处理方案 <span style="color: red;">*</span></label>
            <textarea id="solution" name="solution" class="form-control" required minlength="10" placeholder="请详细描述处理方案，至少10个字">{{ old('solution') }}</textarea>
            <small style="color: #666;">至少输入10个字</small>
        </div>
        <button type="submit" class="btn btn-success">完成工单</button>
    </form>
</div>
@endif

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
