<!DOCTYPE html>
<html>
<head>
    <title>Produk Seller</title>
</head>
<body>
    <h1>Halo, {{ Auth::guard('seller')->user()->name }}</h1>
    <h2>Daftar Produk</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <!-- Form Tambah Produk -->
    <h3>Tambah Produk</h3>
    <form method="POST" action="{{ url('/seller/products') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama Produk" required>
        <input type="number" name="price" placeholder="Harga" required>
        <button type="submit">Tambah</button>
    </form>

    <!-- Daftar Produk & Form Edit -->
    <h3>Edit Produk</h3>
    @foreach($products as $product)
        <form method="POST" action="{{ url('/seller/products/'.$product->id) }}">
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $product->name }}" required>
            <input type="number" name="price" value="{{ $product->price }}" required>
            <button type="submit">Edit</button>
        </form>
    @endforeach
</body>
</html>
