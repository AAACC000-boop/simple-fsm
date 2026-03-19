@extends('layouts.app')

@section('title', '编辑工程师')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2 style="margin-bottom: 20px;">编辑工程师</h2>
    <form method="POST" action="{{ route('admin.engineers.update', $engineer->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="name">姓名 *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $engineer->name) }}" required>
        </div>
        <div class="form-group">
            <label for="level">等级 *</label>
            <select id="level" name="level" required>
                @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('level', $engineer->level) == $i ? 'selected' : '' }}>{{ $i }}级工程师</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="phone">联系方式 *</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $engineer->phone) }}" required>
        </div>
        <div class="form-group">
            <label for="username">用户名 *</label>
            <input type="text" id="username" name="username" value="{{ old('username', $engineer->username) }}" required>
        </div>
        <div class="form-group">
            <label for="password">密码（留空则不修改）</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="actions">
            <button type="submit" class="btn">保存</button>
            <a href="{{ route('admin.engineers.index') }}" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
@endsection
