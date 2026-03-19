@extends('layouts.app')

@section('title', '工单管理 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 工单管理</h1>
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
        <h2 class="card-title">工单列表</h2>
        <a href="{{ route('admin.work-orders.create') }}" class="btn btn-primary">+ 创建工单</a>
    </div>
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.work-orders.index') }}" style="display: flex; gap: 10px;">
            <select name="status" onchange="this.form.submit()">
                <option value="">全部状态</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>待接单</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>处理中</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>已完成</option>
            </select>
            @if(request('status'))
            <a href="{{ route('admin.work-orders.index') }}" class="btn btn-secondary btn-sm">清除筛选</a>
            @endif
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>客户</th>
                <th>负责人</th>
                <th>创建时间</th>
                <th>状态</th>
                <th>工作用时</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($workOrders as $workOrder)
            <tr>
                <td>{{ $workOrder->id }}</td>
                <td>{{ $workOrder->title }}</td>
                <td>{{ $workOrder->customer->name ?? '-' }}</td>
                <td>{{ $workOrder->engineer->name ?? '待分配' }}</td>
                <td>{{ $workOrder->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    @if($workOrder->status === 'pending')
                        <span class="status-badge status-pending">待接单</span>
                    @elseif($workOrder->status === 'processing')
                        <span class="status-badge status-processing">处理中</span>
                    @else
                        <span class="status-badge status-completed">已完成</span>
                    @endif
                </td>
                <td>
                    @if($workOrder->status === 'completed' && $workOrder->work_duration)
                        {{ floor($workOrder->work_duration / 60) }}小时{{ $workOrder->work_duration % 60 }}分钟
                    @else
                        -
                    @endif
                </td>
                <td class="actions">
                    <a href="{{ route('admin.work-orders.show', $workOrder->id) }}" class="btn btn-primary btn-sm">查看</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px;">暂无工单数据</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
