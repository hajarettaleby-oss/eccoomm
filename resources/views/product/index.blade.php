<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
<style>
    table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-family: "Poppins", sans-serif;
    font-size: 15px;
}

table th {
    background-color: #4A4A4A;
    color: #fff;
    padding: 12px;
    text-align: left;
    letter-spacing: 0.5px;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
    transition: 0.3s;
}

</style>
<h2>Hello {{ $name }} , you are {{ $Priv}}</h2>
        <table border="1" cellpadding="8" style="border-collapse: collapse;">
            @if ($Priv === 'admin')
            <a href="{{route('product.form')}}"><img src="{{ asset('icon/add.png') }}" width="50" height="50"></a>@endif
            <br><br>
            @include('product.search')
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Production Date</th>
        <th>Type</th>
        <th>Picture</th>
        <th>Cat_name</th>
        <th>show?</th>
        @if ($Priv === 'admin')
        <th>Delete?</th>
        <th>Update?</th>
    @endif
    @if ($Priv === 'user')
    <th>the Cart</th>@endif
    </tr>
 @foreach ($prods as $prod)
    <tr>
        <td>{{ $prod->id }}</td>
        <td>{{ $prod->name }}</td>
        <td>{{ $prod->price }}</td>
        <td>{{ $prod->description }}</td>
        <td>{{ $prod->production_date }}</td>
        <td>{{ $prod->type }}</td>
        <td><img src="{{ asset('pictures/' . $prod->picture) }}" width="50" height="50"></td>
        <td>{{ $prod->category->name}}</td>
        <td><a href="{{ route('product.show', ['id'=>$prod->id]) }}"><img src="{{ asset('icon/show.png') }}" width="50" height="50"></a></td>
        @if ($Priv === 'admin')<td><a href="{{ route('product.del', ['id'=>$prod->id]) }}"><img src="{{ asset('icon/drop.png') }}" width="50" height="50"></a></td>
        <td><a href="{{ route('product.edit', ['id'=>$prod->id]) }}"><img src="{{ asset('icon/edit.png') }}" width="50" height="50"></a></td>
        @endif
         @if ($Priv === 'user')
        <td>
        <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $prod->id }}">
            <input type="number" name="quantity" value="1" min="1" style="width: 50px;">
            <button type="submit">
                <img src="{{ asset('icon/cart.png') }}" width="50" height="50">
            </button>
        </form>
    </td>
    @endif
    </tr>
     @endforeach
</table>
@if ($Priv === 'user')
<a href="{{ route('cart.show') }}">Show Cart</a><br><br>@endif
<a href="{{ route('auth.logout') }}">logout?</a></td>
</div>
 