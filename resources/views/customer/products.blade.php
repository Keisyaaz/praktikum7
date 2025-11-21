<h1>Product List</h1>
@foreach($products as $product)
    <div>
        <p>{{ $product->name }} - ${{ $product->price }}</p>
        <form action="/cart/add/{{ $product->id }}" method="POST">
            @csrf
            <button type="submit">Add to Cart</button>
        </form>
    </div>
@endforeach
