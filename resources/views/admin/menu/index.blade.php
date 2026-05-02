<a href="{{ route('admin.menu.create') }}">Add New Item</a>

@if(session('success'))
  <p>{{ session('success') }}</p>
@endif

<table border="1">
  <tr>
    <th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th>
  </tr>
  @foreach($items as $item)
  <tr>
    <td><td><img src="{{ asset('storage/' . $item->image) }}" width="60"></td></td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->category }}</td>
    <td>${{ $item->price }}</td>
    <td>
      <a href="{{ route('admin.menu.edit', $item->id) }}">Edit</a>
<form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST">
        @csrf @method('DELETE')
        <button onclick="return confirm('Delete?')">Delete</button>
      </form>
    </td>
  </tr>
  @endforeach
</table>