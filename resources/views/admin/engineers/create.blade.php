@extends('layouts.app')

@section('title', '添加工程师')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2 style="margin-bottom: 20px;">添加工程师</h2>
    <form method="POST" action="{{ route('admin.engineers.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">姓名 *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="level">等级 *</label>
            <select id="level" name="level" required>
                @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('level') == $i ? 'selected' : '' }}>{{ $i }}级工程师</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="phone">联系方式 *</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
        </div>
        <div class="form-group">
            <label for="username">用户名 *</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required>
        </div>
        <div class="form-group">
            <label for="password">密码 *</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="actions">
            <button type="submit" class="btn">保存</button>
            <a href="{{ route('admin.engineers.index') }}" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
@endsection
