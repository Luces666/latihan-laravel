<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createProductModal">
  Product
</button>

<!-- Modal -->
<div class="modal fade" id="createProductModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal Product</h5>
        {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span> --}}
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{" route('products.store') "}}">
          @csrf
          <div class="mb-3 row">
    <label for="name" class="col-sm-3 col-form-label">Product Name</label>
    <div class="col-sm-9">
        <input type="text" class="form-control" id="name" name="name" autofocus>
    </div>
</div>
<div class="mb-3 row">
    <label for="price" class="col-sm-3 col-form-label">Price</label>
    <div class="col-sm-9">
        <input type="number" class="form-control" id="price" name="price">
    </div>
</div>
<div class="mb-3 row">
    <label for="stock" class="col-sm-3 col-form-label">Stock</label>
    <div class="col-sm-9">
        <input type="number" class="form-control" id="stock" name="stock">
    </div>
</div>
<div class="mb-3 row">
    <label for="description" class="col-sm-3 col-form-label">Description</label>
    <div class="col-sm-9">
        <textarea class="form-control" id="description" name="description"></textarea>
    </div>
</div>
<div class="mb-3 row">
    <label for="image" class="col-sm-3 col-form-label">Image</label>
    <div class="col-sm-9">
        <input type="file" class="form-control" id="image" name="image">
    </div>
</div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>