@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ===== FILTER ===== --}}
<form method="GET" class="mb-4 d-flex gap-2">
    <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
    <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">

    <select name="product_id" class="form-control">
        <option value="">-- Tất cả sản phẩm --</option>
        @foreach($products as $id => $name)
            <option value="{{ $id }}" {{ request('product_id') == $id ? 'selected' : '' }}>
                {{ $name }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-primary">Lọc</button>
</form>

{{-- ===== STATS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
             <strong>Doanh thu</strong><br>
            <h4>{{ number_format($totalRevenue) }}đ</h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
             <strong>Đơn hàng</strong><br>
            <h4>{{ $totalOrders }}</h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
             <strong>Đã bán</strong><br>
            <h4>{{ $totalSold }}</h4>
        </div>
    </div>
</div>

{{-- ===== CHART ===== --}}
<div class="row g-4">

    {{-- Doanh thu --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"> Doanh thu theo ngày</div>
            <div class="card-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Trạng thái đơn --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"> Trạng thái đơn</div>
            <div class="card-body">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mt-1">

    {{-- Thanh toán --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"> Thanh toán</div>
            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Top sản phẩm --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"> Top sản phẩm bán chạy</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td><span class="badge bg-success">{{ $item->total }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ===== CHART JS ===== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ===== Doanh thu =====
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json(array_keys($revenues->toArray())),
            datasets: [{
                label: 'Doanh thu',
                data: @json(array_values($revenues->toArray())),
                borderWidth: 2,
                tension: 0.3
            }]
        }
    });

    // ===== Trạng thái =====
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($orderStatus->toArray())),
            datasets: [{
                data: @json(array_values($orderStatus->toArray()))
            }]
        }
    });

    // ===== Thanh toán =====
    new Chart(document.getElementById('paymentChart'), {
        type: 'pie',
        data: {
            labels: @json(array_keys($paymentStats->toArray())),
            datasets: [{
                data: @json(array_values($paymentStats->toArray()))
            }]
        }
    });
</script>

@endsection