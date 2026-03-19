<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - FSM工单管理系统</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .nav { background: #333; padding: 15px 20px; margin-bottom: 20px; }
        .nav a { color: #fff; text-decoration: none; margin-right: 20px; }
        .nav a:hover { color: #ddd; }
        .nav .logout { float: right; }
        .card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: #fff; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5a6268; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-processing { background: #17a2b8; color: #fff; }
        .badge-completed { background: #28a745; color: #fff; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 32px; margin-bottom: 10px; }
        .stat-card p { color: #666; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { width: 120px; font-weight: 500; }
        .detail-value { flex: 1; }
        .actions { margin-top: 20px; }
        .actions .btn { margin-right: 10px; }
    </style>
</head>
<body>
    @if(auth()->check() || session('engineer_id'))
    <nav class="nav">
        @if(auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">仪表盘</a>
            <a href="{{ route('admin.customers.index') }}">客户管理</a>
            <a href="{{ route('admin.engineers.index') }}">工程师管理</a>
            <a href="{{ route('admin.work-orders.index') }}">工单管理</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="logout" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #fff; cursor: pointer; font-size: inherit;">退出登录</button>
            </form>
        @elseif(session('engineer_id'))
            <a href="{{ route('engineer.dashboard') }}">仪表盘</a>
            <a href="{{ route('engineer.work-orders.index') }}">我的工单</a>
            <form method="POST" action="{{ route('engineer.logout') }}" class="logout" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #fff; cursor: pointer; font-size: inherit;">退出登录</button>
            </form>
        @endif
    </nav>
    @endif

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
