
@extends('admin.dashboard')
@section('content')
<style>

.title {
    text-align: center;
    font-size: 28px;
    margin-top: 20px;
    color: #333;
}

.table-container {
    width: 90%;
    margin: 30px auto;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.styled-table th {
    background: #4CAF50;
    color: #fff;
    padding: 12px;
    text-align: left;
}

.styled-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.styled-table tr:hover {
    background: #f1f1f1;
}

.actions {
    display: flex;
    gap: 10px;
}

.btn-edit {
    background: #2196F3;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
}

.btn-edit:hover {
    background: #0b7dda;
}

.btn-delete {
    background: #e91e63;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-delete:hover {
    background: #c2185b;
}

.filter-box {
    width: 90%;
    margin: 10px auto;
    padding: 15px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.filter-row {
    display: flex;
    gap: 10px;
    align-items: center;
}

.filter-input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    flex: 1;
}

.btn-filter {
    padding: 10px 18px;
    background: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-filter:hover {
    background: #45a049;
}

.btn-clear {
    padding: 10px 18px;
    background: #777;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
}

.btn-clear:hover {
    background: #555;
}

</style>

<h2 class="title">Admin Dashboard </h2>




<div class="table-container">
    <table class="styled-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                
               
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($client as $product)
            <tr>
                <td>{{ $product->id }}</td>
             
                <td> <img src="{{ asset('uploads/client/' . $product->image) }}" 
             width="120" 
             class="img-thumbnail mb-2"></td>
              
                
               

               
<td>
                
                   <a href="{{ url('/client/'.$product->id.'/edit') }}" class="btn-edit">Edit</a>





                 <form action="{{ url('/client/'.$product->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Delete this product?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection