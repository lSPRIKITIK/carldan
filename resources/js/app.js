import './bootstrap';
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('materials-container');
    const addBtn = document.getElementById('add-material-btn');

    // ONLY run this script if we are actually on the Create/Edit Product page
    if (container && addBtn) {
        
        // Add a new row
        addBtn.addEventListener('click', function() {
            // Clone the first row
            const firstRow = container.querySelector('.material-row');
            const newRow = firstRow.cloneNode(true);
            
            // Clear the selected values in the new row
            newRow.querySelector('select').value = '';
            newRow.querySelector('input').value = '';
            
            // Append it to the container
            container.appendChild(newRow);
        });

        // Remove a row
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-material')) {
                const rows = container.querySelectorAll('.material-row');
                if (rows.length > 1) {
                    e.target.closest('.material-row').remove();
                } else {
                    alert('A product must contain at least one material.');
                }
            }
        });
    }
});