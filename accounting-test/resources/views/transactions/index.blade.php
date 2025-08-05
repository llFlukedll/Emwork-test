@extends('layouts.app')

@section('title', 'รายการทั้งหมด')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>รายการรายรับ-รายจ่าย</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">เพิ่มรายการใหม่</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="year" class="form-label">ปี</label>
                <select name="year" id="year" class="form-select">
                    <option value="">เลือกปี</option>
                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i + 543 }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label for="month" class="form-label">เดือน</label>
                <select name="month" id="month" class="form-select">
                    <option value="">เลือกเดือน</option>
                    @php
                        $months = [
                            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
                        ];
                    @endphp
                    @foreach($months as $num => $name)
                        <option value="{{ $num }}" {{ request('month') == $num ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-secondary">ค้นหา</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">ล้างการค้นหา</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($transactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>วันที่</th>
                            <th>ประเภท</th>
                            <th>รายการ</th>
                            <th class="text-end">จำนวนเงิน</th>
                            <th>วันที่บันทึก</th>
                            <th>การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $transaction->type == 'income' ? 'รายรับ' : 'รายจ่าย' }}
                                    </span>
                                </td>
                                <td>{{ $transaction->description }}</td>
                                <td class="text-end">{{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-info ">ดู</a>
                                        <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-outline-warning ">แก้ไข</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger " onclick="return confirm('ต้องการลบรายการนี้?')">ลบ</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $transactions->links() }}
        @else
            <div class="text-center py-4">
                <p class="text-muted">ไม่พบรายการ</p>
                <a href="{{ route('transactions.create') }}" class="btn btn-primary">เพิ่มรายการแรก</a>
            </div>
        @endif
    </div>
</div>
@endsection