@extends('layouts.app')

@section('title', '添加客户')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2 style="margin-bottom: 20px;">添加客户</h2>
    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">客户名称 *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="location">地理位置 *</label>
            <input type="text" id="location" name="location" value="{{ old('location') }}" required>
        </div>
        <div class="form-group">
            <label for="contact_person">联系人 *</label>
            <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required>
        </div>
        <div class="form-group">
            <label for="contact_phone">联系方式 *</label>
            <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" required>
        </div>
        <div class="actions">
            <button type="submit" class="btn">保存</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
@endsection
