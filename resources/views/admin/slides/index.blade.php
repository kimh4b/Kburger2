<a href="{{ route('admin.slides.create') }}">Add New Slide</a>

@if(session('success'))
  <p>{{ session('success') }}</p>
@endif

<table border="1">
  <tr>
    <th>Title</th><th>Description</th><th>Button Text</th><th>Actions</th>
  </tr>
  @foreach($slides as $slide)
  <tr>
    <td>{{ $slide->title }}</td>
    <td>{{ $slide->description }}</td>
    <td>{{ $slide->button_text }}</td>
    <td>
      <a href="{{ route('admin.slides.edit', $slide->id) }}">Edit</a>
      <form action="{{ route('admin.slides.destroy', $slide->id) }}" method="POST">
        @csrf @method('DELETE')
        <button onclick="return confirm('Delete?')">Delete</button>
      </form>
    </td>
  </tr>
  @endforeach
</table>