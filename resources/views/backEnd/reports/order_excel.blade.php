<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Purchase</th>
                <th>Sale Price</th>
                <th>Discount</th>
                <th>Discounted Sale Price</th>
                <th>Delivery Fee</th>
                <th>Grand Total</th>
                <th>Profit</th>
                <th>Status</th>
                <th>Order Type</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $value)
                @php
                    $order = $value->order;
                    $statusName = ($order && $order->status) ? $order->status->name : 'Unknown';
                    $variant = implode(' / ', array_filter([$value->product_size, $value->product_color]));
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order ? '#' . $order->invoice_id : 'N/A' }}</td>
                    <td>{{ $value->created_at ? $value->created_at->format('d M, Y') : ($order && $order->created_at ? $order->created_at->format('d M, Y') : '') }}</td>
                    <td>{{ $value->report_customer_name }}</td>
                    <td>{{ $value->report_customer_phone }}</td>
                    <td>{{ $value->report_customer_address }}</td>
                    <td>{{ $value->report_product_code }}</td>
                    <td>{{ $value->product_name }}{{ $variant ? ' (' . $variant . ')' : '' }}</td>
                    <td>{{ $value->report_qty }}</td>
                    <td>{{ number_format($value->report_unit_purchase, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_unit_sale, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_discount, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_discounted_sale, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_delivery_fee, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_grand_total, 2, '.', '') }}</td>
                    <td>{{ number_format($value->report_profit, 2, '.', '') }}</td>
                    <td>{{ $statusName }}</td>
                    <td>{{ $order && $order->order_type ? ucfirst($order->order_type) : 'Online' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="18">No order records found matching the specified criteria.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="8">Total Items Sold:</th>
                <th>{{ $total_item }}</th>
                <th>Cost: {{ number_format($totalPurchase, 2, '.', '') }}</th>
                <th>Gross: {{ number_format($total_sales, 2, '.', '') }}</th>
                <th>{{ number_format($discounts, 2, '.', '') }}</th>
                <th>{{ number_format($total_sales - $discounts, 2, '.', '') }}</th>
                <th>{{ number_format($totalDeliveryFee ?? 0, 2, '.', '') }}</th>
                <th>{{ number_format(($total_sales - $discounts) + ($totalDeliveryFee ?? 0), 2, '.', '') }}</th>
                <th colspan="3"></th>
            </tr>
            <tr>
                <th colspan="9">Net Sales (Revenue):</th>
                <th colspan="4">{{ number_format($total_sales - $discounts, 2, '.', '') }}</th>
                <th colspan="2">Total Net Profit:</th>
                <th colspan="3">{{ number_format($total_sales - $totalPurchase - $discounts, 2, '.', '') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
