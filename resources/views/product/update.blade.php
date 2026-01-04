<style>
    .form-container {
        width: 500px;
        margin: 40px auto;
        background: #f7f7f7;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    input[type="text"],
    input[type="date"],
    input[type="file"],
    input[type="number"],
    textarea {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 15px;
    }

    textarea {
        resize: vertical;
        height: 80px;
    }

    .btns {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
    }

    input[type="submit"],
    input[type="reset"] {
        width: 48%;
        padding: 10px;
        background: #3d3c3cff;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }
</style>

<div class="form-container">
    <h2>Update Product</h2>

    <form action="{{ route('product.update')}}" method="POST" enctype="multipart/form-data">
        @csrf
         <div class="form-group">
            <label for="name">Number</label>
            <input type="Hidden" name="id" value="{{ $prod->id }}">
        </div>
        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" value="{{ $prod->name }}">
        </div>
        <div class="form-group">
            <label for="price">Product Price</label>
            <input type="number" name="price" id="price" value="{{ $prod->price }}">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ $prod->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="production_date">Production Date</label>
            <input type="date" name="production_date" id="production_date" value="{{ $prod->production_date }}">
        </div>

        <div class="form-group">
           <label for="type">Type</label>
            @if ( $prod->type  == 'u') 
              <input type="radio"  name="type" value="U" checked> <label for="unit">Unit</label>
              <input type="radio" name="type" value="W"> <label for="weight">Weight</label>
           @else 
             <input type="radio"  name="type" value="U"> <label for="unit">Unit</label>
             <input type="radio" name="type" value="W" checked> <label for="weight">Weight</label>
          
           @endif
        </div>

        <div class="form-group">
            <label for="picture">Product Picture</label>
            <input type="file" name="picture" id="picture">
        </div>
<div class="form-group">
    <label> Categories</label>
    <select name="Category">
        @foreach($cats as $cat)
            <option value="{{ $cat->id }}"
                @if($prod->cat_id == $cat->id) selected @endif>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>

        <div class="btns">
            <input type="reset" value="Reset">
            <input type="submit" value="Update">
        </div>

    </form>
</div>
