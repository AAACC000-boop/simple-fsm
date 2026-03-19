@extends('layouts.app')

@section('title', '客户管理 - FSM工单管理系统')

@section('header')
<div class="header">
    <div class="header-content">
        <h1>FSM工单管理系统 - 客户管理</h1>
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
        <h2 class="card-title">客户列表</h2>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ 新增客户</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>客户名称</th>
                <th>地理位置</th>
                <th>联系人</th>
                <th>联系方式</th>
                <th>创建时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->location }}</td>
                <td>{{ $customer->contact_person }}</td>
                <td>{{ $customer->contact_phone }}</td>
                <td>{{ $customer->created_at->format('Y-m-d H:i') }}</td>
                <td class="actions">
                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-warning btn-sm">编辑</a>
                    <form method="POST" action="{{ route('admin.customers.destroy', $customer->id) }}" style="display: inline;" onsubmit="return confirm('确定要删除该客户吗？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">删除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px;">暂无客户数据</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
