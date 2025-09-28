<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard - Categories & Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: #f8f9fa;
    min-height: 100vh;
  }
  #sidebar {
    height: 100vh;
    overflow-y: auto;
    border-right: 1px solid #dee2e6;
    background: white;
  }
  #sidebar .category-link {
    cursor: pointer;
  }
  #sidebar .category-link.active {
    background-color: #007bff;
    color: white;
  }
  #productList .card {
    transition: transform 0.2s ease;
  }
  #productList .card:hover {
    transform: scale(1.03);
    box-shadow: 0 5px 15px rgb(0 123 255 / 0.5);
  }
  .product-image {
    height: 150px;
    object-fit: contain;
  }
  .discount-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    padding: 3px 7px;
    border-radius: 3px;
  }
</style>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
    <?php include 'header.php'; ?>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar categories -->
    <nav id="sidebar" class="col-md-3 p-3">
      <h4>Categories</h4>
      <ul class="list-group" id="categoryList">
        <!-- category links will be appended here -->
      </ul>
    </nav>

    <!-- Products display -->
    <main class="col-md-9 p-3">
      <h4>Products</h4>
      <div id="productList" class="row gy-4">
        <!-- product cards will show here -->
      </div>
    </main>
  </div>
</div>


<script>
$(function() {
  const categoriesApiUrl = '../../../BE/admin/categories/categories_fetch.php';
  const productsApiBaseUrl = '../../../BE/admin/products/products_fetch_by_category.php';

  
  // Load categories
  function loadCategories() {
    $.getJSON(categoriesApiUrl)
      .done(function(categories) {
        if (!categories.length) {
          $('#categoryList').html('<li class="list-group-item">No categories found</li>');
          return;
        }
        let html = '';
        categories.forEach(cat => {
          html += `<li class="list-group-item category-link" data-id="${cat.category_id}">${cat.name}</li>`;
        });
        $('#categoryList').html(html);
        // Automatically select first category to load products initially
        $('#categoryList .category-link:first').addClass('active');
        loadProducts(categories[0].category_id);
      })
      .fail(function() {
        $('#categoryList').html('<li class="list-group-item text-danger">Failed to load categories.</li>');
      });
  }

  // Load products by category id
  function loadProducts(categoryId) {
    $('#productList').html('<p>Loading products...</p>');
    $.getJSON(productsApiBaseUrl, { category_id: categoryId })
      .done(function(products) {
        if (!products.length) {
          $('#productList').html('<p>No products found in this category.</p>');
          return;
        }
        let html = '';
        products.forEach(p => {
        html += `
            <div class="col-md-4">
            <div class="card position-relative">
                ${p.discount > 0 ? `<span class="discount-badge">${p.discount}% OFF</span>` : ''}
                <img src="../../../BE/admin/products/${p.image}" class="card-img-top product-image" alt="${p.name}">
                <div class="card-body">
                <h5 class="card-title">${p.name}</h5>
                <p class="card-text">Price: ₹${p.price}</p>
                <p class="card-text">Category: ${p.category_name}</p>
                <div class="d-flex align-items-center gap-2 mt-3">
                    <button class="btn btn-outline-secondary btn-sm quantity-minus" data-product-id="${p.product_id}">−</button>
                    <input type="text" readonly class="form-control quantityInput" value="1" style="width: 50px; text-align: center;" data-product-id="${p.product_id}"/>
                    <button class="btn btn-outline-secondary btn-sm quantity-plus" data-product-id="${p.product_id}">+</button>
                    <button class="btn btn-success addToCartBtn" data-product-id="${p.product_id}">Add to Cart</button>
                </div>
                </div>
            </div>
            </div>
        `;
        });


        $('#productList').html(html);
      })
      .fail(function() {
        $('#productList').html('<p class="text-danger">Failed to load products.</p>');
      });
  }

  // Click handler for categories
  $('#categoryList').on('click', '.category-link', function() {
    const $this = $(this);
    if ($this.hasClass('active')) return; // already active
    $('#categoryList .category-link').removeClass('active');
    $this.addClass('active');
    const categoryId = $this.data('id');
    loadProducts(categoryId);
  });

  $('#productList').on('click', '.quantity-plus', function() {
    const $input = $(this).siblings('.quantityInput');
    let val = parseInt($input.val()) || 1;
    $input.val(val + 1);
   });

    $('#productList').on('click', '.quantity-minus', function() {
      const $input = $(this).siblings('.quantityInput');
      let val = parseInt($input.val()) || 1;
      if(val > 1) $input.val(val - 1);
    });

    $('#productList').on('click', '.addToCartBtn', function() {
    const productId = $(this).data('product-id');
    const quantity = parseInt($(this).siblings('.quantityInput').val());
    const userId = parseInt(localStorage.getItem('user_id'));

    console.log("UserID:", userId, "ProductID:", productId, "Quantity:", quantity); // Debug log here

    if (isNaN(quantity) || quantity < 1) {
      alert("Please enter a valid quantity");
      return;
    }

    if (!userId) {
      alert("User not logged in or missing user ID");
      return;
    }

    $.ajax({
      url: '../../../BE/customer/cart_add.php',
      method: 'POST',
      dataType: 'json',
      data: { user_id: userId, product_id: productId, quantity: quantity },
      success: function(res) {
        if (res.success) {
          alert("Product added to cart successfully");
        } else {
          alert(res.message || 'Failed to add to cart');
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        alert('AJAX error: ' + textStatus + ', ' + errorThrown + '\nResponse: ' + jqXHR.responseText);
      }
    });
  });


  loadCategories();
});
</script>
</body>
</html>
