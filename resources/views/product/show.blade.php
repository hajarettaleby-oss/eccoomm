<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->


     <h1>Product Details</h1>
<p>ID: <br>{{ $prod->id }}</p>
<p>>Name: <br>{{ $prod->name }}</p>
<p>Description: <br>{{ $prod->description }}</p>
<p>Production Date: <br> {{ $prod->production_date }}</p>
<p>Type: <br> {{ $prod->type }}</p>
<p>Price: <br> {{ $prod->price }}</p>
<p>Picture:{{ $prod->picture }}</p>
<p> Category id : <br> {{ $prod->cat_id }}</p>
<button><a href="{{ route('product', ['prod' =>$prod]) }}">Back</a></button>
</div>
