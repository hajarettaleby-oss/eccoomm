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
        color: #2b4112ff;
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
        background:#2b4112ff;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }

    input[type="reset"] {
        background: #2b4112ff;
    }

    input[type="submit"]:hover {
        background: #2b4112ff;
    }

    input[type="reset"]:hover {
        background: #2b4112ff;
    }
</style>

<div class="form-container">
    <h2>Add New Product</h2>

    <form action="{{ route('product.add') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" placeholder="Enter product name">
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Describe the product"></textarea>
        </div>

        <div class="form-group">
            <label for="production_date">Production Date</label>
            <input type="date" name="production_date" id="production_date">
        </div>

        <div class="form-group">
    <label>Type</label>
    
    <div>
        <label>Unit</label>
            <input type="radio" name="type" value="U">
    </div>

    <div>
        <label>Weight</label>
            <input type="radio" name="type" value="W">
    </div>
</div>
        <div class="form-group">
            <label for="picture">Product Picture</label>
            <input type="file" name="picture" id="picture">
        </div>
        <div class="form-group"></div>
        <label> Categories</label>
           <select name="Category">
              <option value="">Choose here</option>
               @foreach($cats as $cat)
                 <option value="{{ $cat->id }}">
                      {{ $cat->name }}
                 </option>
               @endforeach

           </select>
</div>

        <div class="btns">
            <input type="reset" value="Reset">
            <input type="submit" value="Save">
        </div>

    </form>
</div>

