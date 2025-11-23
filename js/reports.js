function generateReport(reportType) {
    // Open report in new window
    window.open(`generate_report.php?type=${reportType}`, '_blank');
}

// Handle custom report form submission
document.getElementById('customReportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const params = new URLSearchParams(formData);
    window.open(`generate_report.php?${params.toString()}`, '_blank');
});
