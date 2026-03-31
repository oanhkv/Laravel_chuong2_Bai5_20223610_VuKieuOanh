@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h4>Danh sách lịch hẹn</h4>
                <a href="{{ route('appointments.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Đặt lịch mới
                </a>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Khách hàng</th>
                            <th>Ngày</th>
                            <th>Giờ</th>
                            <th>Ghi chú</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $app)
                            <tr class="{{ $app->is_canceled ? 'table-secondary' : '' }}">
                                <td><strong>{{ $app->customer->name }}</strong></td>
                                <td>{{ $app->appointment_date->format('d/m/Y') }}</td>
                                <td>{{ $app->appointment_time }}</td>
                                <td>{{ $app->notes ?? '-' }}</td>
                                <td>
                                    @if (!$app->is_canceled)
                                        <form action="{{ route('appointments.cancel', $app) }}" method="POST" onsubmit="return confirm('Xác nhận hủy lịch?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Hủy</button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary">Đã hủy</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Chưa có lịch nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection