@extends('layouts.app')

@section('title', '我的工单')

@section('content')
<h2 style="margin-bottom: 20px;">我的工单</h2>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="{{ route('engineer.work-orders.index') }}">
        <div style="display: flex; gap: 10px; align-items: center;">
            <label>筛选状态：</label>
            <select name="status" onchange="this.form.submit()">
                <option value="">全部</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>待接单</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>处理中</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>已完成</option>
            </select>
        </div>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>标题</th>
                <th>客户</th>
                <th>状态</th>
                <th>创建时间</th>
                <th>工作用时</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workOrders as $order)
            <tr>
                <td>{{ $order->title }}</td>
                <td>{{ $order->customer->name }}</td>
                <td>
                    @if($order->status === 'pending')
                        <span class="badge badge-pending">待接单</span>
                    @elseif($order->status === 'processing')
                        <span class="badge badge-processing">处理中</span>
                    @else
                        <span class="badge badge-completed">已完成</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $order->isCompleted() ? $order->duration_formatted : '-' }}</td>
                <td>
                    <a href="{{ route('engineer.work-orders.show', $order->id) }}" class="btn btn-sm">查看</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $workOrders->links() }}
</div>
@endsection
