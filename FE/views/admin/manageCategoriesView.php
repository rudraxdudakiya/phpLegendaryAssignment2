<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Categories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1 0 auto; 
    }

    footer {
      flex-shrink: 0;
    }
  </style>

</head>
<body>
  <?php include 'nav-admin.php'; ?>

  <main>
    <div class="container"><br><br><br>
      <h2>Category Management</h2>

      <form id="addCategoryForm" class="mb-4 w-50">
        <div class="input-group">
          <input type="text" class="form-control" id="categoryName" placeholder="New category name" required />
          <button type="submit" class="btn btn-primary">Add Category</button>
        </div>
      </form>

      <table class="table table-bordered w-50" id="categoryTable">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </main>
<?php include '../footer.php'; ?>

<script>
function loadCategories() {
  $.getJSON('../../../BE/admin/categories/categories_fetch.php', function(data) {
    let rows = '';
    data.forEach(cat => {
      rows += `<tr>
        <td>${cat.category_id}</td>
        <td>${cat.name}</td>
        <td>
          <button data-id="${cat.category_id}" class="btn btn-danger btn-sm delete-btn">Delete</button>
        </td>
      </tr>`;
    });
    $('#categoryTable tbody').html(rows);
  });
}

$(document).ready(function() {
  loadCategories();

  $('#addCategoryForm').submit(function(e) {
    e.preventDefault();
    const name = $('#categoryName').val().trim();
    if(!name) return;
    $.post('../../BE/admin/categories/categories_add.php', { name }, function(res) {
      if(res.success){
        $('#categoryName').val('');
        loadCategories();
      } else {
        alert(res.message);
      }
    }, 'json');
  });

  $(document).on('click', '.delete-btn', function() {
    if(confirm('Are you sure you want to delete this category?')){
      const id = $(this).data('id');
      $.post('../../BE/admin/categories/categories_delete.php', { id }, function(res) {
        if(res.success) {
          loadCategories();
        } else {
          alert(res.message);
        }
      }, 'json');
    }
  });
});
</script>

</body>
</html>
