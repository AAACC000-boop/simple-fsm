@extends('layouts.app')

@section('title', '工单详情')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 20px;">工单详情</h2>
    
    <div class="detail-row">
        <div class="detail-label">工单标题：</div>
        <div class="detail-value">{{ $workOrder->title }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工单内容：</div>
        <div class="detail-value">{{ $workOrder->content }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">客户名称：</div>
        <div class="detail-value">{{ $workOrder->customer->name }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">客户位置：</div>
        <div class="detail-value">{{ $workOrder->customer->location }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">联系人：</div>
        <div class="detail-value">{{ $workOrder->customer->contact_person }} ({{ $workOrder->customer->contact_phone }})</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">要求等级：</div>
        <div class="detail-value">{{ $workOrder->required_level }}级工程师</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">负责人：</div>
        <div class="detail-value">
            @if($workOrder->engineer)
                {{ $workOrder->engineer->name }} ({{ $workOrder->engineer->level }}级)
            @else
                未分配
            @endif
        </div>
    </div>
    <div class="detail-row">
        <div class="detail-label">状态：</div>
        <div class="detail-value">
            @if($workOrder->status === 'pending')
                <span class="badge badge-pending">待接单</span>
            @elseif($workOrder->status === 'processing')
                <span class="badge badge-processing">处理中</span>
            @else
                <span class="badge badge-completed">已完成</span>
            @endif
        </div>
    </div>
    <div class="detail-row">
        <div class="detail-label">创建时间：</div>
        <div class="detail-value">{{ $workOrder->created_at->format('Y-m-d H:i:s') }}</div>
    </div>
    @if($workOrder->started_at)
    <div class="detail-row">
        <div class="detail-label">开始时间：</div>
        <div class="detail-value">{{ $workOrder->started_at->format('Y-m-d H:i:s') }}</div>
    </div>
    @endif
    @if($workOrder->completed_at)
    <div class="detail-row">
        <div class="detail-label">完成时间：</div>
        <div class="detail-value">{{ $workOrder->completed_at->format('Y-m-d H:i:s') }}</div>
    </div>
    <div class="detail-row">
        <div class="detail-label">工作用时：</div>
        <div class="detail-value">{{ $workOrder->duration_formatted }}</div>
    </div>
    @endif
    @if($workOrder->solution)
    <div class="detail-row">
        <div class="detail-label">处理方案：</div>
        <div class="detail-value">{{ $workOrder->solution }}</div>
    </div>
    @endif
    
    <div class="actions">
        <a href="{{ route('admin.work-orders.index') }}" class="btn btn-secondary">返回列表</a>
    </div>
</div>
@endsection
