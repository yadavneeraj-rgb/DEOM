<!DOCTYPE html>
<html>
<head>
    <title>Admin - Add Product</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { margin-bottom: 30px; }
        input, button {
            display: block;
            margin: 10px 0;
            padding: 10px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        img { width: 60px; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>Add Product (Admin Panel)</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ url('admin/products') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Product Price</label>
        <input type="number" name="price" required>

        <label>Product Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Add Product</button>
    </form>

    <hr>

    <h2>All Products</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
        </tr>

        @foreach($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>
                @if($p->image)
                    <img src="{{ asset('storage/' . $p->image) }}" alt="">
                @else
                    No Image
                @endif
            </td>
            <td>{{ $p->name }}</td>
            <td>₹{{ $p->price }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>
