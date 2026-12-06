@extends('layouts.admin.print_app')

@section('content')
    <div class="table-responsive">
        <table id="dataTable" class="table table-bordered table-sm">
            <thead class="text-nowrap">
                <tr>
                    <th class="px-3 text-center" width="20">SL#</th>
                    <th class="px-3">Product Name</th>
                    <th class="px-3">Product Code</th>
                    <th class="px-3">UOM</th>
                    <th class="px-3 text-center" width="90">Opening</th>
                    <th class="px-3 text-center" width="90">In</th>
                    <th class="px-3 text-center" width="90">Out</th>
                    <th class="px-3 text-center" width="90">Stock Balance</th>
                </tr>
            </thead>
            <tbody>
                @php $key = 1; @endphp
                @forelse ($data['stocks'] as $row)
                    @php
                        $balance = $row->opening_qty + $row->in_qty - $row->out_qty;
                    @endphp
                    <tr>
                        <td class="text-center px-3">{{ $key++ }}</td>
                        <td class="px-3">{{ $row->product->name ?? '' }}</td>
                        <td class="px-3">{{ $row->product->code ?? '' }}</td>
                        <td class="px-3">{{ $row->product->attribute->name ?? '' }}</td>
                        <td class="text-center px-3">{{ number_format($row->opening_qty, 2) }}</td>
                        <td class="text-center px-3">{{ number_format($row->in_qty, 2) }}</td>
                        <td class="text-center px-3">{{ number_format($row->out_qty, 2) }}</td>
                        <td class="text-center px-3">{{ number_format($balance, 2) }}</td>
                    </tr>
                @empty
                @endforelse
            </tbody>
            @if (count($data['stocks']) > 0)
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4" class="px-3">Total</td>
                        <td class="px-3">{{ number_format($data['stocks']->sum('opening_qty'), 2) }}</td>
                        <td class="px-3">{{ number_format($data['stocks']->sum('in_qty'), 2) }}</td>
                        <td class="px-3">{{ number_format($data['stocks']->sum('out_qty'), 2) }}</td>
                        <td class="px-3">
                            {{ number_format($data['stocks']->sum('opening_qty') + $data['stocks']->sum('in_qty') - $data['stocks']->sum('out_qty'), 2) }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
    <div style="padding-top: 30px;">Print Date & Time : {{ date('d-m-Y h:i:s A') }}</div>
@endsection
@if (!empty($auto_print))
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
@endif
