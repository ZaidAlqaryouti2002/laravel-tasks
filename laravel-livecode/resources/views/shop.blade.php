<h1>Our Products</h1>

<ul>
    @forelse ($products as $product)
        <li>
            {{ $loop->iteration }}.
            {{ $product['name'] }} -
            {{ number_format($product['price'], 2) }} JOD

            <span @class([
                'in' => $product['in_stock'],
                'out' => !$product['in_stock'],
            ])>
                {{ $product['in_stock'] ? 'In Stock' : 'Out of Stock' }}
            </span>
        </li>
    @empty
        <li>No products available.</li>
    @endforelse
</ul>