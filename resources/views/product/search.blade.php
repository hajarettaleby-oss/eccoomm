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

    input[type="reset"] {
        background: #3d3c3cff;
    }

    input[type="submit"]:hover {
        background: #3d3c3cff;
    }

    input[type="reset"]:hover {
        background: #3d3c3cff;
    }

</style>
<form class="search-box" action="{{ route('product.search') }}" method="GET">
    <input type="text" name="keyword" placeholder="Search..." required>
    <button type="submit">Search</button>
</form>
