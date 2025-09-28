<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>My Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
<?php include 'header.php'; ?>


<div class="container my-4">
  <h2>Your Shopping Cart</h2>

  <div id="cartMsg"></div>

  <table class="table table-striped" id="cartTable">
    <thead>
      <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price (₹)</th>
        <th>Quantity</th>
        <th>Subtotal (₹)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Cart items will be injected here -->
    </tbody>
  </table>

  <div class="text-end fw-bold fs-5">
    Total: ₹<span id="cartTotal">0.00</span>
  </div>
    <div class="flex-grow-1">
      <label for="couponCode" class="form-label">Coupon Code</label>
      <div class="col-4 p-0">
        <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code" />
      </div>
    <div class="mt-4">
      <button id="applyCouponBtn" class="btn btn-primary">Apply Coupon</button>
      <div id="couponMsg" class="mt-2"></div>

    </div>
  </div>

<div class="text-end">
  <button class="btn btn-success" id="checkoutBtn">Proceed to Checkout</button>
</div>

</div>

<script>
$(function() {
  const userId = parseInt(localStorage.getItem('user_id'));
  const cartFetchUrl = '../../../BE/customer/cart_fetch.php';
  const cartUpdateUrl = '../../../BE/customer/cart_update.php';
  const cartDeleteUrl = '../../../BE/customer/cart_delete.php';

  function loadCart() {
    $.getJSON(cartFetchUrl, { user_id: userId })
      .done(function(data) {
        if (!data.length) {
          $('#cartTable tbody').html('<tr><td colspan="5" class="text-center">Your cart is empty</td></tr>');
          $('#cartTotal').text('0.00');
          return;
        }
        let html = '';
        let total = 0;
        data.forEach(item => {
          const priceNum = Number(item.price);
          const subtotal = priceNum * item.quantity;
          total += subtotal;
          html += `<tr data-id="${item.cart_id}">
            <td><img src="../../../BE/admin/products/${item.image}" alt="${item.product_name}" style="height: 80px; object-fit: contain;" /></td>
            <td>${item.product_name}</td>
            <td>${priceNum.toFixed(2)}</td>
            <td><input type="number" min="1" class="form-control quantityInput" value="${item.quantity}" style="width: 70px;" disabled /></td>
            <td>${subtotal.toFixed(2)}</td>
            <td>
              <button class="btn btn-primary btn-sm updateBtn">Update</button>
              <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
            </td>
          </tr>`;

        });
        $('#cartTable tbody').html(html);
        $('#cartTotal').text(total.toFixed(2));
      })

      .fail(function() {
        $('#cartMsg').html('<div class="alert alert-danger">Failed to load cart.</div>');
      });
  }
$('#applyCouponBtn').click(function() {
  let couponCode = $('#couponCode').val().trim();
  let cartTotal = parseFloat($('#cartTotal').text());

  if (!couponCode) {
    $('#couponMsg').text('Please enter a coupon code');
    return;
  }

  $.post('../../../BE/customer/apply_coupon.php', { coupon_code: couponCode, cart_total: cartTotal }, function(res) {
    console.log('Response:', res);
    if (res.success) {
      $('#couponMsg').html(`
        <div class="alert alert-success">
          Discount Applied: ₹${res.discount}<br/>
          Final Price: ₹${res.final_price}<br/>
          ${res.estimated_delivery}
        </div>
      `);

      $('#cartTotal').text(res.final_price);
    } else {
      $('#couponMsg').html('<div class="alert alert-danger">' + res.message + '</div>');
    }
  }, 'json').fail(function() {
    $('#couponMsg').html('<div class="alert alert-danger">Failed to apply coupon. Please try again.</div>');
  });
});



  $('#cartTable').on('click', '.updateBtn', function() {
    const $btn = $(this);
    const $tr = $btn.closest('tr');
    const $input = $tr.find('.quantityInput');

    if ($btn.text() === 'Update') {
      $input.prop('disabled', false).focus();
      $btn.text('Save');
    } else {
      const quantity = parseInt($input.val());
      if (isNaN(quantity) || quantity < 1) {
        alert('Quantity must be at least 1');
        return;
      }

      $btn.prop('disabled', true);
      $.post(cartUpdateUrl, { cart_id: $tr.data('id'), quantity: quantity })
        .done(function(res) {
          if (res.success) {
            $input.prop('disabled', true);
            $btn.text('Update');

            const priceNum = Number($tr.find('td:nth-child(3)').text());
            const subtotal = priceNum * quantity;
            $tr.find('td:nth-child(5)').text(subtotal.toFixed(2));

            let total = 0;
            $('#cartTable tbody tr').each(function() {
              const sub = parseFloat($(this).find('td:nth-child(5)').text());
              if (!isNaN(sub)) total += sub;
            });
            $('#cartTotal').text(total.toFixed(2));
          } else {
            alert(res.message || 'Failed to update quantity');
          }
        })
        .fail(function() {
          alert('Error updating cart item');
        })
        .always(function() {
          $btn.prop('disabled', false);
        });
    }
  });



  $('#cartTable').on('click', '.deleteBtn', function() {
    const $tr = $(this).closest('tr');
    const cartId = $tr.data('id');
    if (!confirm('Delete this item from cart?')) return;

    $.post(cartDeleteUrl, { cart_id: cartId })
      .done(function(res) {
        if (res.success) {
          loadCart();
        } else {
          alert(res.message || 'Failed to delete item');
        }
      })
      .fail(function() {
        alert('Error deleting cart item');
      });
  });

  $('#checkoutBtn').on('click', function() {
    alert('Checkout feature coming soon!');
  });

  loadCart();
});
</script>

</body>
</html>
