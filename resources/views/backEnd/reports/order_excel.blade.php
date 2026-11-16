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
                <th>Product Name</th>
                <th>Qty</th>
                <th>Purchase</th>
                <th>Sale Price</th>
                <th>Item Total</th>
                <th>Profit</th>
                <th>Status</th>
                <th>Order Type</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $value)
                @php
                    $order = $value->order;
                    $unitPurchase = ($value->purchase_price && $value->purchase_price > 0)
                        ? (float) $value->purchase_price
                        : (float) ($value->product->purchase_price ?? 0);
                    $unitSale = (float) ($value->sale_price ?? 0);
                    $qty = (int) ($value->qty ?? 1);
                    $itemTotal = $qty * $unitSale;
                    $itemPurchaseTotal = $qty * $unitPurchase;
                    $itemProfit = $itemTotal - $itemPurchaseTotal;
                    $customerName = $value->shipping ? $value->shipping->name : ($order && $order->customer ? $order->customer->name : 'N/A');
                    $customerPhone = $value->shipping ? $value->shipping->phone : ($order && $order->customer ? $order->customer->phone : 'N/A');
                    $customerAddress = $value->shipping ? $value->shipping->address : ($order && $order->customer ? $order->customer->address : 'N/A');
                    $statusName = ($order && $order->status) ? $order->status->name : 'Unknown';
                    $variant = implode(' / ', array_filter([$value->product_size, $value->product_color]));
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order ? '#' . $order->invoice_id : 'N/A' }}</td>
                    <td>{{ $value->created_at ? $value->created_at->format('d M, Y') : ($order && $order->created_at ? $order->created_at->format('d M, Y') : '') }}</td>
                    <td>{{ $customerName }}</td>
                    <td>{{ $customerPhone }}</td>
                    <td>{{ $customerAddress }}</td>
                    <td>{{ $value->product_name }}{{ $variant ? ' (' . $variant . ')' : '' }}</td>
                    <td>{{ $qty }}</td>
                    <td>{{ number_format($unitPurchase, 2, '.', '') }}</td>
                    <td>{{ number_format($unitSale, 2, '.', '') }}</td>
                    <td>{{ number_format($itemTotal, 2, '.', '') }}</td>
                    <td>{{ number_format($itemProfit, 2, '.', '') }}</td>
                    <td>{{ $statusName }}</td>
                    <td>{{ $order && $order->order_type ? ucfirst($order->order_type) : 'Online' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14">No order records found matching the specified criteria.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7">Total Items Sold:</th>
                <th>{{ $total_item }}</th>
                <th>Cost: {{ number_format($totalPurchase, 2, '.', '') }}</th>
                <th colspan="2">Gross Sales: {{ number_format($total_sales, 2, '.', '') }}</th>
                <th colspan="3">Discount: {{ number_format($discounts, 2, '.', '') }}</th>
            </tr>
            <tr>
                <th colspan="8">Net Sales (Revenue):</th>
                <th colspan="3">{{ number_format($total_sales - $discounts, 2, '.', '') }}</th>
                <th colspan="2">Total Net Profit:</th>
                <th>{{ number_format($total_sales - $totalPurchase - $discounts, 2, '.', '') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
