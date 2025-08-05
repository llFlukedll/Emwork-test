@extends('layouts.app')

@section('title', 'รายละเอียดรายการ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">รายละเอียดรายการ</h4>
                <div>
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning btn-sm">แก้ไข</a>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">กลับ</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>ประเภท:</strong></div>
                    <div class="col-sm-9">
                        <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }} fs-6">
                            {{ $transaction->type == 'income' ? 'รายรับ' : 'รายจ่าย' }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>รายการ:</strong></div>
                    <div class="col-sm-9">{{ $transaction->description }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>จำนวนเงิน:</strong></div>
                    <div class="col-sm-9">
                        <span class="fs-5 {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                            {{ number_format($transaction->amount, 2) }} บาท
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>วันที่ใช้จ่าย:</strong></div>
                    <div class="col-sm-9">{{ $transaction->transaction_date->format('d/m/Y') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>วันที่บันทึก:</strong></div>
                    <div class="col-sm-9">{{ $transaction->created_at->format('d/m/Y H:i:s') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>แก้ไขล่าสุด:</strong></div>
                    <div class="col-sm-9">{{ $transaction->updated_at->format('d/m/Y H:i:s') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection