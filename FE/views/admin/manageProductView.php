<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Manage Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <style>
    html, body { height:100%; margin:0; display:flex; flex-direction:column; }
    main { flex:1 0 auto; }
    footer { flex-shrink:0; }
    body { background:#f5f6fa; }
    .card { border:none; }
    .custom-table thead tr { border-bottom:2px solid #007bff; background:#f8f9fa; }
    .custom-table th, .custom-table td { vertical-align:middle; border-top:none; border-bottom:1px solid #dee2e6; font-size:15px; }
    .custom-table th.id-col, .custom-table td.id-col { border-right:2px solid #007bff; width:60px; text-align:center; font-weight:bold; }
    .custom-table tbody tr:nth-child(even){ background:#f0f2f5; }
    .custom-table tbody tr:hover{ background:#e2e6ea; transition:background .2s; }
    .custom-table th { font-weight:600; color:#333; }
    .vr { min-height:400px; margin:auto 0; }
    .img-preview { max-height:80px; display:block; margin-top:.5rem; }
  </style>
</head>
<body>
  <?php include 'nav-admin.php' ?> 

  <div class="container">
    <br><br><br>
    <a href="manageCategoriesView.php" class="btn btn-primary btn-sm position-relative me-2">
      <i class="bi bi-folder2 me-1"></i> Manage Categories
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">Go</span>
    </a>

    <main>
      <div class="container py-2 px-0">
        <div class="row justify-content-center align-items-start">

          <!-- Form -->
          <div class="col-md-3">
            <div class="card shadow-sm rounded-4 mb-4">
              <div class="card-body">
                <h3 class="card-title mb-4 text-primary">Add Product</h3>
                <form id="addProductForm" enctype="multipart/form-data">
                  <input type="hidden" id="product_id" name="product_id" value="">
                  <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category_id" class="form-select" required></select>
                  </div>
                  <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" name="name" class="form-control" required />
                  </div>
                  <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input id="price" type="number" name="price" step="0.01" class="form-control" required />
                  </div>
                  <div class="mb-3">
                    <label for="discount" class="form-label">Discount (%)</label>
                    <input id="discount" type="number" name="discount" step="0.01" class="form-control" />
                  </div>
                  <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-control"></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input id="image" type="file" name="image" accept="image/*" class="form-control" />
                    <img id="currentImagePreview" class="img-preview" src="" alt="" style="display:none;">
                  </div>
                  <div class="form-check mb-3">
                    <input type="checkbox" id="active" name="active" class="form-check-input" checked />
                    <label for="active" class="form-check-label">Active</label>
                  </div>
                  <button type="submit" class="btn btn-primary w-100" id="submitBtn">Add Product</button>
                  <button type="button" id="cancelEditBtn" class="btn btn-light w-100 mt-2" style="display:none;">Cancel Edit</button>
                </form>
              </div>
            </div>
          </div>

          <!-- divider -->
          <div class="col-md-1 d-flex justify-content-center align-items-stretch">
            <div class="vr" style="width:3px; background:#e0e0e0; height:100%;"></div>
          </div>

          <!-- Table -->
          <div class="col-md-8">
            <div class="card shadow-sm rounded-4">
              <div class="card-body">
                <h4 class="card-title mb-4 text-primary">Product List</h4>
                <div class="table-responsive">
                  <table class="table custom-table" id="productTable">
                    <thead>
                      <tr>
                        <th class="id-col">ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </main>
  </div>

  <?php include '../footer.php' ?>

<script>
$(function() {
  // Load categories, returns promise
  function loadCategories(selectedId = '') {
    return $.getJSON('../../../BE/admin/categories/categories_fetch.php')
      .done(function(categories) {
        const $cat = $('#category');
        $cat.empty().append('<option value="">Select Category</option>');
        categories.forEach(cat => {
          // Use loose equality so numeric/string id match works
          const sel = (cat.category_id == selectedId) ? 'selected' : '';
          $cat.append(`<option value="${cat.category_id}" ${sel}>${cat.name}</option>`);
        });
      });
  }

  // Load products table
  function loadProducts() {
    $.getJSON('../../../BE/admin/products/products_fetch.php')
      .done(function(products) {
        let rows = '';
        products.forEach(prod => {
          // No heavy escaping required since we won't store description in data-* attributes now
          rows += `
            <tr data-id="${prod.product_id}">
              <td>${prod.product_id}</td>
              <td>${escapeHtml(prod.name)}</td>
              <td>${escapeHtml(prod.category_name)}</td>
              <td>₹${parseFloat(prod.price).toFixed(2)}</td>
              <td>${parseFloat(prod.discount).toFixed(2)}%</td>
              <td>${prod.image ? `<img src="../../../BE/admin/products/${prod.image}" style="height:50px;">` : 'No Image'}</td>
              <td>${prod.active == 1 ? 'Active' : 'Inactive'}</td>
              <td>
                <button class="btn btn-warning btn-sm edit-btn" data-id="${prod.product_id}">Edit</button>
                <button class="btn btn-danger btn-sm delete-btn" data-id="${prod.product_id}">Delete</button>
              </td>
            </tr>`;
        });
        $('#productTable tbody').html(rows);
      })
      .fail(function() {
        alert('Failed to load products.');
      });
  }

  // Helper: escape minimal html for table output
  function escapeHtml(str) {
    if (!str && str !== 0) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  // Reset the form to Add mode
  function resetForm() {
    $('#product_id').val('');
    $('#addProductForm')[0].reset();
    $('#submitBtn').text('Add Product');
    $('#cancelEditBtn').hide();
    $('#currentImagePreview').hide().attr('src','');
  }

  // Initially load categories and products
  loadCategories().always(loadProducts);

  // When Edit clicked: fetch the product by id and populate form
  $(document).on('click', '.edit-btn', function() {
    const id = $(this).data('id');

    // fetch full product list (or you can implement a product_fetch_by_id.php if you want)
    $.getJSON('../../../BE/admin/products/products_fetch.php')
      .done(function(products) {
        const prod = products.find(p => String(p.product_id) === String(id));
        if (!prod) { alert('Product data not found.'); return; }

        // populate form fields
        $('#product_id').val(prod.product_id);
        $('#name').val(prod.name);
        $('#price').val(prod.price);
        $('#discount').val(prod.discount);
        $('#description').val(prod.description || '');
        $('#active').prop('checked', prod.active == 1);

        // If image exists show preview
        if (prod.image) {
          $('#currentImagePreview').attr('src', `../../BE/admin/products/${prod.image}`).show();
        } else {
          $('#currentImagePreview').hide().attr('src','');
        }

        // Load categories then select the right one (ensures options exist)
        loadCategories(prod.category_id).done(function() {
          $('#category').val(prod.category_id);
        });

        $('#submitBtn').text('Update Product');
        $('#cancelEditBtn').show();

        // scroll to form
        $('html,body').animate({ scrollTop: $('#addProductForm').offset().top - 100 }, 250);
      })
      .fail(function() {
        alert('Failed to fetch product data for editing.');
      });
  });

  // Cancel edit: restore add mode
  $('#cancelEditBtn').on('click', function() { resetForm(); });

  // Submit add / update
  $('#addProductForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const isEdit = $('#product_id').val() !== '';
    const url = '../../../BE/admin/products/product_add_edit.php';

    $.ajax({
      url: url,
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json'
    }).done(function(res) {
      if (res.success) {
        alert(res.message || 'Saved successfully');
        resetForm();
        loadCategories(); // refresh categories if needed
        loadProducts();
      } else {
        alert(res.message || 'Save failed');
      }
    }).fail(function() {
      alert('Server or network error while saving product.');
    });
  });

  // Delete product
  $(document).on('click', '.delete-btn', function() {
    const id = $(this).data('id');
    if (!confirm('Are you sure you want to delete this product?')) return;
    $.post('../../../BE/admin/products/product_delete.php', { id }, function(res) {
      if (res && res.success) {
        loadProducts();
      } else {
        alert((res && res.message) ? res.message : 'Delete failed');
      }
    }, 'json').fail(function() {
      alert('Network/server error while deleting product.');
    });
  });
});
</script>
</body>
</html>
