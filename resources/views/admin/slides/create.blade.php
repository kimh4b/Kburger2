<h2>Add New Slide</h2>

<form action="{{ route('admin.slides.store') }}" method="POST">
  @csrf

  <div>
    <label>Title</label>
    <input type="text" name="title" required>
  </div>

  <div>
    <label>Description</label>
    <textarea name="description" required></textarea>
  </div>

  <div>
    <label>Button Text</label>
    <input type="text" name="button_text" value="Order Now" required>
  </div>

  <button type="submit">Save</button>
  <a href="{{ route('admin.slides.index') }}">Cancel</a>
</form>