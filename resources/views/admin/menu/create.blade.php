<form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <input type="text" name="name" placeholder="Name" required>
  <textarea name="description" placeholder="Description" required></textarea>
  <input type="number" name="price" placeholder="Price" step="0.01" required>
  <input type="file" name="image" required>
  <select name="category" required>
    <option value="burger">Burger</option>
    <option value="pizza">Pizza</option>
    <option value="pasta">Pasta</option>
    <option value="fries">Fries</option>
  </select>
  <button type="submit">Save</button>
</form>