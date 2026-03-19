@extends('layouts.app')

@section('title', '工程师管理 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 工程师管理</h1>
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
        <h2 class="card-title">工程师列表</h2>
        <a href="{{ route('admin.engineers.create') }}" class="btn btn-primary">+ 新增工程师</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>姓名</th>
                <th>等级</th>
                <th>联系方式</th>
                <th>账号</th>
                <th>状态</th>
                <th>创建时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($engineers as $engineer)
            <tr>
                <td>{{ $engineer->id }}</td>
                <td>{{ $engineer->name }}</td>
                <td>{{ $engineer->level }}级</td>
                <td>{{ $engineer->contact_phone }}</td>
                <td>{{ $engineer->username }}</td>
                <td>
                    @if($engineer->status === 'idle')
                        <span class="status-badge status-completed">空闲</span>
                    @else
                        <span class="status-badge status-processing">忙碌</span>
                    @endif
                </td>
                <td>{{ $engineer->created_at->format('Y-m-d H:i') }}</td>
                <td class="actions">
                    <a href="{{ route('admin.engineers.edit', $engineer->id) }}" class="btn btn-warning btn-sm">编辑</a>
                    <form method="POST" action="{{ route('admin.engineers.destroy', $engineer->id) }}" style="display: inline;" onsubmit="return confirm('确定要删除该工程师吗？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">删除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px;">暂无工程师数据</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
