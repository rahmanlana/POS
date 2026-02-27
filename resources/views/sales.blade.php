@extends('layouts.app')

@section('content')
    <div class="card border-primary shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <span>Transaksi Penjualan</span>
            <span class="badge bg-light text-primary">ID Transaksi: #POS-{{ rand(1000, 9999) }}</span>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Kopi Susu</td>
                        <td>2</td>
                        <td>Rp 15.000</td>
                        <td>Rp 30.000</td>
                    </tr>
                    <tr>
                        <td>Roti Bakar</td>
                        <td>1</td>
                        <td>Rp 10.000</td>
                        <td>Rp 10.000</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="fw-bold table-primary">
                        <td colspan="3" class="text-end">Total Bayar:</td>
                        <td>Rp 40.000</td>
                    </tr>
                </tfoot>
            </table>
            <button class="btn btn-primary w-100 mt-3">Selesaikan Transaksi</button>
        </div>
    </div>
@endsection