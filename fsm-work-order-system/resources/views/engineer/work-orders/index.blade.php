@extends('layouts.app')

@section('title', '我的工单 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 工程师工作台</h1>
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
        <h2 class="card-title">我的工单</h2>
    </div>
    <div class="filter-bar">
        <form method="GET" action="{{ route('engineer.work-orders.index') }}" style="display: flex; gap: 10px;">
            <select name="status" onchange="this.form.submit()">
                <option value="">全部状态</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>待接单</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>处理中</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>已完成</option>
            </select>
            @if(request('status'))
            <a href="{{ route('engineer.work-orders.index') }}" class="btn btn-secondary btn-sm">清除筛选</a>
            @endif
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>客户</th>
                <th>所需等级</th>
                <th>创建时间</th>
                <th>状态</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($workOrders as $workOrder)
            <tr>
                <td>{{ $workOrder->id }}</td>
                <td>{{ $workOrder->title }}</td>
                <td>{{ $workOrder->customer->name ?? '-' }}</td>
                <td>{{ $workOrder->required_level }}级</td>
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
                <td class="actions">
                    <a href="{{ route('engineer.work-orders.show', $workOrder->id) }}" class="btn btn-primary btn-sm">查看</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px;">暂无助工数据</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
