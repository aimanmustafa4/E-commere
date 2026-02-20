<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Products</title>
</head>

<body>

    <h1>Product Page</h1>

<ol>

    @if ($allProducts->isNotEmpty())
    <h2>Available Products( {{$allProducts->count()}} )</h2>
    {{-- for each --}}
    @foreach ($allProducts as $items )
            <li>{{$items->name}} ... {{ $items->description }}</li>
    @endforeach


    @else
        <div>no data to show</div>
    @endif
    
</ol>



</body>

</html>
