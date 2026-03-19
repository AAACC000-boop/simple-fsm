@extends('layouts.app')

@section('title', '客户列表')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>客户列表</h2>
    <a href="{{ route('admin.customers.create') }}" class="btn">添加客户</a>
</div>

<div class="card">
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
            @foreach($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->location }}</td>
                <td>{{ $customer->contact_person }}</td>
                <td>{{ $customer->contact_phone }}</td>
                <td>{{ $customer->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm">编辑</a>
                    <form method="POST" action="{{ route('admin.customers.destroy', $customer->id) }}" style="display: inline;" onsubmit="return confirm('确定删除？')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">删除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $customers->links() }}
</div>
@endsection
