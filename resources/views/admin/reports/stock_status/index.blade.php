@extends('layouts.admin.report_app')

@section('form')
    <div class="row g-3">
        <input type="hidden" name="print" value="">
        <input type="hidden" name="filter" value="1">

        <div class="col-md-6 col-sm-6">
            <label for="category_id" class="form-label"><b>Category</b></label>
            <select name="category_id[]" id="category_id" class="form-select select" data-placeholder="Select Category" multiple>
                <option value=""></option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ is_array($category_id) && in_array($category->id, $category_id) ? 'selected' : '' }}>
                        {{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6">
            <label for="product_id" class="form-label"><b>Products</b></label>
            <select name="product_id[]" id="product_id" class="form-select select" data-placeholder="Select Products" multiple>
                <option value=""></option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}"
                        {{ is_array($product_id) && in_array($product->id, $product_id) ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->code }})</option>
                @endforeach
            </select>
        </div>
    </div>
@endsection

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
                        <td colspan="4" class="text-end px-3" style="color:white !important;">Total</td>
                        <td class="text-center px-3" style="color:white !important;">{{ number_format($data['stocks']->sum('opening_qty'), 2) }}</td>
                        <td class="text-center px-3" style="color:white !important;">{{ number_format($data['stocks']->sum('in_qty'), 2) }}</td>
                        <td class="text-center px-3" style="color:white !important;">{{ number_format($data['stocks']->sum('out_qty'), 2) }}</td>
                        <td class="text-center px-3" style="color:white !important;">
                            {{ number_format($data['stocks']->sum('opening_qty') + $data['stocks']->sum('in_qty') - $data['stocks']->sum('out_qty'), 2) }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
@endsection

@push('js')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "order": false,
                dom: 'Bfrtip',
                buttons: [
                    'excelHtml5',
                    {
                        'text': '<i class="fal fa-file-pdf"></i> Print',
                        'className': 'getPdf',
                    },
                ]
            });

            // Category বদলালে product list reload
            $(document).on('change', '#category_id, #product_type', function() {
                let category_id = $('#category_id').val();
                let product_type = $('#product_type').length ? $('#product_type').val() : null;

                $.ajax({
                    url: "{{ route('admin.stock-status.index') }}",
                    type: "GET",
                    dataType: "json",
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    data: {
                        category_id: category_id,
                        product_type: product_type,
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            let $product = $('#product_id');
                            $product.empty().append('<option value=""></option>');
                            $.each(response.products, function(key, value) {
                                $product.append(
                                    `<option value="${value.id}">${value.name} (${value.code})</option>`
                                );
                            });
                            $product.trigger('change');
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.status, xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.getPdf', function(e) {
                e.preventDefault();
                $('input[name="print"]').val('true');
                $('.filter_form')[0].setAttribute("target", "_blank");
                $('.filter_form').submit();
            });

            $(document).on('click', '#filter_btn', function(e) {
                e.preventDefault();
                $('input[name="print"]').val('');
                $('.filter_form')[0].setAttribute("target", "_self");
                $('.filter_form').submit();
            });
        });
    </script>
@endpush