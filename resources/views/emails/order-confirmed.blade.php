<h2>New Order Recived</h2>
<p><strong>Customer:</strong> {{ $data['order']->first_name }} {{ $data['order']->last_name }}</p>
<p><strong>Email:</strong> {{ $data['order']->email }}</p>
<p><strong>Total:</strong> RS {{ $data['order']->total }}</p>

<h4>Order Items:</h4>
<ul>
@foreach($data['items'] as $item)
    <li>{{ $item->product_name }} (x{{ $item->quantity }}) - RS {{ $item->price }}</li>
@endforeach
</ul>
