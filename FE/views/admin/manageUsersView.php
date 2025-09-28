<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Users</title>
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

    .editable {
      background-color: #f0f8ff;
    }
  </style>
</head>
<body>
  <?php include 'nav-admin.php' ?> 

  <main>
    <div class="container"><br><br><br>

      <h3>Users List</h3>

      <div class="mb-3">
        <label for="filterBlocked" class="form-label">Filter Users:</label>
        <select id="filterBlocked" class="form-select" style="width: 200px;">
          <option value="">All Users</option>
          <option value="0">Unblocked Users</option>
          <option value="1">Blocked Users</option>
        </select>
      </div>
      
      <table class="table table-bordered" id="usersTable">
        <thead class="table-secondary">
          <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Update</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </main>

  <?php include '../footer.php' ?>

  <script>
    function loadUsers(blocked) {
      $.getJSON('../../../BE/admin/users/users_fetch.php', { blocked: blocked }, function(users) {
        let rows = '';
        users.forEach(user => {
          rows += `
            <tr data-id="${user.user_id}">
              <td>${user.user_id}</td>
              <td class="editable-field" data-field="username">${user.username}</td>
              <td class="editable-field" data-field="email">${user.email}</td>
              <td class="editable-field" data-field="role">${user.role}</td>
              <td class="editable-field" data-field="blocked" 
                  style="background-color: ${user.blocked == 1 ? '#f8d7da' : '#d4edda'}; 
                        color: ${user.blocked == 1 ? '#721c24' : '#155724'};">
                ${user.blocked == 1 ? 'Blocked' : 'Active'}
              </td>
              <td>${user.created_at}</td>
              <td>
                <button data-id="${user.user_id}" class="btn btn-sm edit-btn" style="background:skyblue; ">
                  Edit
                </button>
                <button data-id="${user.user_id}" class="btn btn-sm save-btn" style="display: none; background: lightgreen;">
                  Save
                </button>
              </td>
              <td>
                <button data-id="${user.user_id}" class="btn btn-sm delete-btn btn-danger">
                  Delete
                </button>
              </td>
            </tr>`;
        });
        $('#usersTable tbody').html(rows);
      });
    }

    loadUsers(''); 

    $('#filterBlocked').on('change', function() {
      const val = $(this).val();
      loadUsers(val);
    });

    $('#usersTable').on('click', '.edit-btn', function() {
      const row = $(this).closest('tr');
      
      row.find('.editable-field').each(function() {
        const text = $(this).text();
        const field = $(this).data('field');

        if (field === 'blocked') {
          const dropdown = `
            <select class="form-control" data-field="blocked">
              <option value="1" ${text === 'Blocked' ? 'selected' : ''}>Blocked</option>
              <option value="0" ${text === 'Active' ? 'selected' : ''}>Active</option>
            </select>`;
          $(this).html(dropdown);
        } else  if (field === 'role') {
          const dropdown = `
            <select class="form-control" data-field="blocked">
              <option value="Customer" ${text === 'Customer' ? 'selected' : ''}>Customer</option>
              <option value="Admin" ${text === 'Admin' ? 'selected' : ''}>Admin</option>
            </select>`;
          $(this).html(dropdown);
        } else {
          $(this).html(`<input type="text" class="form-control" value="${text}" data-field="${field}" />`);
        }
      });

      row.find('.save-btn').show();
      row.find('.edit-btn').hide();
      row.find('.editable-field[data-field="username"] input').focus();
    });

    $('#usersTable').on('click', '.save-btn', function() {
      const row = $(this).closest('tr');
      const userId = $(this).data('id');
      const updatedData = {};

      row.find('.editable-field').each(function() {
        const field = $(this).data('field');
        let newValue;

        if (field === 'blocked' || field === 'role') {
          newValue = $(this).find('select').val();  
        } else {
          newValue = $(this).find('input').val();  
        }

        updatedData[field] = newValue;
      });

      $.ajax({
        url: '../../../BE/admin/users/user_update.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
          user_id: userId,
          username: updatedData.username,
          email: updatedData.email,
          role: updatedData.role,
          blocked: updatedData.blocked
        }),
        success: function(response) {
          if (response.status === 'success') {
            alert('User updated successfully!');
            
            row.find('.editable-field').each(function() {
              const field = $(this).data('field');
              const newValue = updatedData[field];

              if (field === 'blocked') {
                $(this).text(newValue == 1 ? 'Blocked' : 'Active');
              } else if (field === 'role') {
                $(this).text(newValue);
              } else {
                $(this).text(newValue);
              }
            });

            row.find('.save-btn').hide();
            row.find('.edit-btn').show();
          } else {
            alert('Error updating user: ' + response.message);
          }
        },
        error: function() {
          alert('Failed to update user.');
        }
      });
    });

    $('#usersTable').on('click', '.delete-btn', function() {
      const userId = $(this).data('id');
      if (confirm('Are you sure you want to delete this user?')) {
        $.ajax({
          url: '../../../BE/admin/users/user_delete.php', 
          type: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({ user_id: userId }),
          success: function(response) {
            if (response.status === 'success') {
              loadUsers($('#filterBlocked').val());
            } else {
              alert('Error deleting user: ' + response.message);
            }
          },
          error: function() {
            alert('Failed to delete user.');
          }
        });
      }
    });
  </script>

</body>
</html>
