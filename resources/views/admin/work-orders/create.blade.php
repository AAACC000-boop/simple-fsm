@extends('layouts.app')

@section('title', '创建工单')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2 style="margin-bottom: 20px;">创建工单</h2>
    <form method="POST" action="{{ route('admin.work-orders.store') }}" id="workOrderForm">
        @csrf
        <div class="form-group">
            <label for="customer_id">客户 *</label>
            <select id="customer_id" name="customer_id" required>
                <option value="">请选择客户</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="title">工单标题 *</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="form-group">
            <label for="content">工单内容 *</label>
            <textarea id="content" name="content" required>{{ old('content') }}</textarea>
        </div>
        <div class="form-group">
            <label for="required_level">工程师等级要求 *</label>
            <select id="required_level" name="required_level" required>
                @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('required_level') == $i ? 'selected' : '' }}>{{ $i }}级及以上工程师</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label for="engineer_id">指派工程师（可选，不选则自动分配）</label>
            <select id="engineer_id" name="engineer_id">
                <option value="">自动分配</option>
            </select>
        </div>
        <div class="actions">
            <button type="submit" class="btn">创建</button>
            <a href="{{ route('admin.work-orders.index') }}" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>

<script>
document.getElementById('required_level').addEventListener('change', function() {
    const level = this.value;
    const engineerSelect = document.getElementById('engineer_id');
    
    fetch('{{ route("admin.work-orders.available-engineers") }}?level=' + level)
        .then(response => response.json())
        .then(data => {
            engineerSelect.innerHTML = '<option value="">自动分配</option>';
            data.forEach(engineer => {
                const option = document.createElement('option');
                option.value = engineer.id;
                option.textContent = engineer.name + ' (' + engineer.level + '级)';
                engineerSelect.appendChild(option);
            });
        });
});

document.getElementById('required_level').dispatchEvent(new Event('change'));
</script>
@endsection
