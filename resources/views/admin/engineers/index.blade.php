@extends('layouts.app')

@section('title', '工程师列表')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>工程师列表</h2>
    <a href="{{ route('admin.engineers.create') }}" class="btn">添加工程师</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>姓名</th>
                <th>等级</th>
                <th>联系方式</th>
                <th>用户名</th>
                <th>状态</th>
                <th>创建时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($engineers as $engineer)
            <tr>
                <td>{{ $engineer->id }}</td>
                <td>{{ $engineer->name }}</td>
                <td>{{ $engineer->level }}级</td>
                <td>{{ $engineer->phone }}</td>
                <td>{{ $engineer->username }}</td>
                <td>
                    @if($engineer->status === 'idle')
                        <span class="badge badge-completed">空闲</span>
                    @else
                        <span class="badge badge-processing">忙碌</span>
                    @endif
                </td>
                <td>{{ $engineer->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('admin.engineers.edit', $engineer->id) }}" class="btn btn-sm">编辑</a>
                    <form method="POST" action="{{ route('admin.engineers.destroy', $engineer->id) }}" style="display: inline;" onsubmit="return confirm('确定删除？')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">删除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $engineers->links() }}
</div>
@endsection
