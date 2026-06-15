<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add products</title>
</head>
<body>
<form action="{{route('product.store')}}" method="POST">
     @csrf
   <label for="name">Product Name</label>
   <input type="text" id="name" name="name">

    <label for="price">Price</label>
   <input type="number" id="price" name="price">

    <label for="category">Category</label>
    <select name="category" id="category">
    <option value="Electronics">Electronics</option>
    <option value="Clothes">Clothes</option>
    <option value="Accessories">Accessories</option>
</select>

<label for="description">Description</label>
<textarea id="description" name="description"></textarea>
 <button type="submit">submit</button>
</form>
</body>
</html>
