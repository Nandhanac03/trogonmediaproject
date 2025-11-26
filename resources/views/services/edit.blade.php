@extends('admin.dashboard')
@section('content')

<style>
.edit-inline-container {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.edit-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

.btn-update {
    background: #2196F3;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-update:hover {
    background: #0b7dda;
}

</style>



<tbody>

    <!-- HIDDEN EDIT ROW -->
    <tr id="edit-row-{{ $services->id }}" style="display: none;">
        <td colspan="6">
            <form action="{{ url('/services/'.$services->id) }}" method="POST" class="edit-inline-form">
                @csrf
                @method('PUT')

                <div class="edit-inline-container">

                    <input type="text" name="name" value="{{ $services->name }}" class="edit-input">

                    <textarea name="desc" class="edit-input">{{ $services->desc }}</textarea>

                    <input type="text" name="link" value="{{ $services->link }}" class="edit-input">

                   <div class="mb-3">
    <label class="form-label">Existing Image</label><br>

    @if($services->image)
        <img src="{{ asset('uploads/services/' . $services->image) }}" 
             width="120" 
             class="img-thumbnail mb-2">
    @else
        <p>No image available</p>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Change Image</label>
    <input type="file" name="image" class="form-control">
</div>


                    <button type="submit" class="btn-update">Update</button>
                </div>
            </form>
        </td>
    </tr>

</tbody>
<script>
function toggleEdit(id) {
    let row = document.getElementById('edit-row-' + id);
    row.style.display = (row.style.display === 'none') ? '' : 'none';
}
</script>

@endsection
