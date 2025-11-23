function openAddUserModal() {
    document.getElementById('userModalTitle').textContent = 'Add User';
    document.getElementById('userForm').reset();
    document.getElementById('password').required = true;
    document.getElementById('userModal').style.display = 'block';
}

function closeUserModal() {
    document.getElementById('userModal').style.display = 'none';
}

function editUser(userId) {
    // Fetch user data and populate form
    fetch('get_user.php?id=' + userId)
        .then(response => response.json())
        .then(user => {
            document.getElementById('userModalTitle').textContent = 'Edit User';
            document.querySelector('[name="username"]').value = user.username;
            document.querySelector('[name="full_name"]').value = user.full_name;
            document.querySelector('[name="role"]').value = user.role;
            document.querySelector('[name="contact_number"]').value = user.contact_number || '';
            document.getElementById('password').required = false;
            document.getElementById('userModal').style.display = 'block';
        });
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch('delete_user.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({user_id: userId})
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('User deleted successfully');
                location.reload();
            } else {
                alert('Failed to delete user');
            }
        });
    }
}

document.getElementById('userForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('save_user.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('User saved successfully');
            location.reload();
        } else {
            alert('Failed to save user: ' + result.message);
        }
    });
});
function openAddUserModal() {
            document.getElementById('modalTitle').textContent = 'Add New User';
            document.getElementById('actionType').value = 'add';
            document.getElementById('userId').value = '';
            document.getElementById('passwordField').style.display = 'block';
            document.getElementById('password').required = true;
            document.getElementById('username').disabled = false; 
            document.getElementById('userForm').reset();
            document.getElementById('userModal').style.display = 'flex';
        }

        function closeUserModal() {
            document.getElementById('userModal').style.display = 'none';
            document.getElementById('userForm').reset();
            document.getElementById('username').disabled = false; 
        }

        function editUser(userId) {
            fetch(`users.php?action=get_user&user_id=${userId}`)
                .then(response => response.json())
                .then(user => {
                    document.getElementById('modalTitle').textContent = 'Edit User';
                    document.getElementById('actionType').value = 'edit';
                    document.getElementById('userId').value = user.user_id;
                    document.getElementById('username').value = user.username;
                    document.getElementById('username').disabled = false; 
                    document.getElementById('fullName').value = user.full_name;
                    document.getElementById('role').value = user.role;
                    document.getElementById('contactNumber').value = user.contact_number || '';
                    document.getElementById('passwordField').style.display = 'none';
                    document.getElementById('password').required = false;
                    document.getElementById('userModal').style.display = 'flex';
                });
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch('users.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            action: 'delete',
                            user_id: userId
                        })
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            alert(result.message);
                            location.reload();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    });
            }
        }

        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const data = {
                action: document.getElementById('actionType').value,
                username: document.getElementById('username').value,
                full_name: document.getElementById('fullName').value,
                role: document.getElementById('role').value,
                contact_number: document.getElementById('contactNumber').value,
                password: document.getElementById('password').value || null,
                user_id: document.getElementById('userId').value
            };

            fetch('users.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert(result.message);
                        closeUserModal();
                        location.reload();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
        });

        // Close modal when clicking outside
        document.getElementById('userModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUserModal();
            }
        });