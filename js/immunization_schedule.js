function markAsAdministered(childId, immunizationId) {
    if (confirm('Mark this immunization as done?')) {
        fetch('mark_done.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'immunization_id=' + immunizationId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload(); // Reload to show updated data
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating immunization');
        });
    }
}

function sendReminder(contact) {
    if (confirm('Send SMS reminder to ' + contact + '?')) {
        alert('Reminder sent to: ' + contact);
    }
}

function printSchedule() {
    window.print();
}
