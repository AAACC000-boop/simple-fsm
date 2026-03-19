@extends('layouts.app')

@section('title', '创建工单 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 创建工单</h1>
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
        <h2 class="card-title">创建工单</h2>
    </div>
    <form method="POST" action="{{ route('admin.work-orders.store') }}">
        @csrf
        <div class="form-group">
            <label for="title">工单标题 <span style="color: red;">*</span></label>
            <input type="text" id="title" name="title" class="form-control" required value="{{ old('title') }}">
        </div>
        <div class="form-group">
            <label for="content">工单内容 <span style="color: red;">*</span></label>
            <textarea id="content" name="content" class="form-control" required>{{ old('content') }}</textarea>
        </div>
        <div class="form-group">
            <label for="customer_id">选择客户 <span style="color: red;">*</span></label>
            <select id="customer_id" name="customer_id" class="form-control" required>
                <option value="">请选择客户</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="required_level">所需工程师等级 <span style="color: red;">*</span></label>
            <select id="required_level" name="required_level" class="form-control" required>
                <option value="">请选择等级</option>
                @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('required_level') == $i ? 'selected' : '' }}>{{ $i }}级工程师</option>
                @endfor
            </select>
            <small style="color: #666;">高等级工程师可以接低等级任务</small>
        </div>
        <div class="form-group">
            <label for="engineer_id">指派工程师</label>
            <select id="engineer_id" name="engineer_id" class="form-control">
                <option value="">自动分配（空闲且等级>=所需等级）</option>
                @foreach($engineers as $engineer)
                    @if($engineer->status === 'idle')
                    <option value="{{ $engineer->id }}" data-level="{{ $engineer->level }}" {{ old('engineer_id') == $engineer->id ? 'selected' : '' }}>
                        {{ $engineer->name }} ({{ $engineer->level }}级) - 空闲
                    </option>
                    @endif
                @endforeach
            </select>
            <small style="color: #666;">如不选择，系统将自动分配空闲且等级>=所需等级的工程师（优先选择低等级工程师）</small>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">创建工单</button>
            <a href="{{ route('admin.work-orders.index') }}" class="btn btn-secondary">返回</a>
        </div>
    </form>
</div>

<script>
document.getElementById('required_level').addEventListener('change', function() {
    const requiredLevel = parseInt(this.value) || 1;
    const engineerSelect = document.getElementById('engineer_id');
    const options = engineerSelect.querySelectorAll('option[data-level]');

    options.forEach(function(option) {
        const engineerLevel = parseInt(option.getAttribute('data-level'));
        if (engineerLevel >= requiredLevel) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
            if (option.selected) {
                option.selected = false;
            }
        }
    });
});

document.getElementById('required_level').dispatchEvent(new Event('change'));
</script>
@endsection
