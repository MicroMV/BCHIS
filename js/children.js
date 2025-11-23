
let currentChildId = null;

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Child';
    document.getElementById('childForm').reset();
    currentChildId = null;
    document.getElementById('childModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('childModal').style.display = 'none';
}

function searchChildren() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const table = document.getElementById('childrenTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell) {
                const text = cell.textContent || cell.innerText;
                if (text.toLowerCase().indexOf(input) > -1) {
                    found = true;
                    break;
                }
            }
        }
        rows[i].style.display = found ? '' : 'none';
    }
}

function viewChild(childId) {
    window.location.href = `child_profile.php?id=${childId}`;
}

async function editChild(childId) {
    try {
        const response = await fetch(`get_child.php?id=${childId}`);
        const child = await response.json();
        
        document.getElementById('modalTitle').textContent = 'Edit Child';
        currentChildId = childId;
        
        document.querySelector('[name="first_name"]').value = child.first_name;
        document.querySelector('[name="last_name"]').value = child.last_name;
        document.querySelector('[name="middle_name"]').value = child.middle_name || '';
        document.querySelector('[name="birth_date"]').value = child.birth_date;
        document.querySelector('[name="gender"]').value = child.gender;
        document.querySelector('[name="address"]').value = child.address;
        document.querySelector('[name="guardian_name"]').value = child.guardian_name;
        document.querySelector('[name="guardian_contact"]').value = child.guardian_contact;
        document.querySelector('[name="guardian_relation"]').value = child.guardian_relation || '';
        
        document.getElementById('childModal').style.display = 'block';
    } catch (error) {
        console.error('Error loading child data:', error);
        alert('Failed to load child data');
    }
}

async function deleteChild(childId) {
    if (confirm('Are you sure you want to delete this child record?')) {
        try {
            const response = await fetch('delete_child.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ child_id: childId })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Child record deleted successfully');
                location.reload();
            } else {
                alert('Failed to delete child record');
            }
        } catch (error) {
            console.error('Error deleting child:', error);
            alert('Failed to delete child record');
        }
    }
}

// Check for duplicate child before adding
async function checkDuplicateChild(firstName, lastName, birthDate) {
    try {
        const response = await fetch('check_duplicate_child.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                first_name: firstName,
                last_name: lastName,
                birth_date: birthDate
            })
        });
        
        const result = await response.json();
        return result.isDuplicate || false;
    } catch (error) {
        console.error('Error checking duplicate:', error);
        return false;
    }
}

document.getElementById('childForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Check for duplicates only when adding new child (not editing)
    if (!currentChildId) {
        const isDuplicate = await checkDuplicateChild(
            data.first_name,
            data.last_name,
            data.birth_date
        );
        
        if (isDuplicate) {
            alert('This child already exists in the system. Please check the records.');
            return;
        }
    }
    
    const url = currentChildId ? 'update_child.php' : 'add_child.php';
    
    if (currentChildId) {
        data.child_id = currentChildId;
    }
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(currentChildId ? 'Child updated successfully' : 'Child added successfully');
            location.reload();
        } else {
            alert('Operation failed: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred');
    }
});

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('childModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
};
