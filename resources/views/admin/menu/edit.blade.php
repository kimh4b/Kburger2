<form action="{{ route('admin.menu.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
  @csrf @method('PUT')
  <input type="text" name="name" value="{{ $menuItem->name }}" required>
  <textarea name="description" required>{{ $menuItem->description }}</textarea>
  <input type="number" name="price" value="{{ $menuItem->price }}" step="0.01" required>
  <img src="{{ asset('storage/' . $menuItem->image) }}" width="80">
  <input type="file" name="image">
  <select name="category" required>
    @foreach(['burger','pizza','pasta','fries'] as $cat)
      <option value="{{ $cat }}" {{ $menuItem->category == $cat ? 'selected' : '' }}>
        {{ ucfirst($cat) }}
      </option>
    @endforeach
  </select>
  <button type="submit">Update</button>
</form>