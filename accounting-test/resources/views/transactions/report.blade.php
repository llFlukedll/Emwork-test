@extends('layouts.app')

@section('title', 'รายงานรายรับ-รายจ่าย')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>รายงานรายรับ-รายจ่าย</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.report') }}" class="row g-3">
            <div class="col-md-3">
                <label for="year" class="form-label">ปี</label>
                <select name="year" id="year" class="form-select">
                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i + 543 }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label for="month" class="form-label">เดือน</label>
                <select name="month" id="month" class="form-select">
                    @php
                        $months = [
                            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
                        ];
                    @endphp
                    @foreach($months as $num => $name)
                        <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary">แสดงรายงาน</button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">รายรับทั้งหมด</h5>
                <h3 class="card-text">{{ number_format($report['income'], 2) }} บาท</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">รายจ่ายทั้งหมด</h5>
                <h3 class="card-text">{{ number_format($report['expense'], 2) }} บาท</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white {{ $report['balance'] >= 0 ? 'bg-info' : 'bg-warning' }}">
            <div class="card-body">
                <h5 class="card-title">ยอดคงเหลือ</h5>
                <h3 class="card-text">{{ number_format($report['balance'], 2) }} บาท</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">รายการประจำเดือน {{ $months[$month] }} {{ $year + 543 }}</h5>
    </div>
    <div class="card-body">
        @if($report['transactions']->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>วันที่</th>
                            <th>ประเภท</th>
                            <th>รายการ</th>
                            <th class="text-end">จำนวนเงิน</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['transactions']->sortBy('transaction_date') as $transaction)
                            <tr>
                                <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $transaction->type == 'income' ? 'รายรับ' : 'รายจ่าย' }}
                                    </span>
                                </td>
                                <td>{{ $transaction->description }}</td>
                                <td class="text-end {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type == 'income' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary">
                            <th colspan="3" class="text-end">สรุปยอดคงเหลือ:</th>
                            <th class="text-end {{ $report['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($report['balance'], 2) }} บาท
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted">ไม่พบรายการในเดือนนี้</p>
            </div>
        @endif
    </div>
</div>
@endsection