<h2>Edit Slide</h2>

<form action="{{ route('admin.slides.update', $slide->id) }}" method="POST">
  @csrf @method('PUT')

  <div>
    <label>Title</label>
    <input type="text" name="title" value="{{ $slide->title }}" required>
  </div>

  <div>
    <label>Description</label>
    <textarea name="description" required>{{ $slide->description }}</textarea>
  </div>

  <div>
    <label>Button Text</label>
    <input type="text" name="button_text" value="{{ $slide->button_text }}" required>
  </div>

  <button type="submit">Update</button>
  <a href="{{ route('admin.slides.index') }}">Cancel</a>
</form>