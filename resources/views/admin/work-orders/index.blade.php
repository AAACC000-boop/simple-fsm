@extends('layouts.app')

@section('title', '工单列表')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>工单列表</h2>
    <a href="{{ route('admin.work-orders.create') }}" class="btn">创建工单</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>标题</th>
                <th>客户</th>
                <th>负责人</th>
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
                <td>{{ $order->engineer ? $order->engineer->name : '未分配' }}</td>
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
                    <a href="{{ route('admin.work-orders.show', $order->id) }}" class="btn btn-sm">查看</a>
                    @if(!$order->isCompleted())
                    <form method="POST" action="{{ route('admin.work-orders.destroy', $order->id) }}" style="display: inline;" onsubmit="return confirm('确定删除？')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">删除</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $workOrders->links() }}
</div>
@endsection
