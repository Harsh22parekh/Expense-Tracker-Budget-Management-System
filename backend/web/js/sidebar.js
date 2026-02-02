//sidebar js
document.addEventListener("DOMContentLoaded", function () {

    // Get all dropdown menus
    const dropdowns = document.querySelectorAll(".menu-dropdown");

    dropdowns.forEach(drop => {
        const toggle = drop.querySelector(".dropdown-toggle");

        toggle.addEventListener("click", function () {
            drop.classList.toggle("open");
        });
    });

});

//dashboard js
document.addEventListener('DOMContentLoaded', function(){

    // PIE CHART
    const categoryCtx = document.getElementById('categoryPieChart')?.getContext('2d');
    if (categoryCtx) {
        const categoryLabels = window.dashboardData.categoryLabels;
        const categoryValues = window.dashboardData.categoryValues;

        new Chart(categoryCtx, {
            type: 'pie',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: [
                        '#007bff', '#28a745', '#ffc107', '#dc3545',
                        '#6f42c1', '#20c997', '#fd7e14'
                    ]
                }]
            },
        });
    }

    // BAR CHART
    const barCtx = document.getElementById('expenseBarChart')?.getContext('2d');
    if (barCtx) {
        const barLabels = window.dashboardData.monthLabels;
        const barValues = window.dashboardData.monthValues;

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [{
                    label: 'Monthly Expenses',
                    data: barValues,
                    backgroundColor: '#17a2b8'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

});

//sidebar search
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('sidebarSearch');
    const menuItems = document.querySelectorAll('.menu > a.menu-item');
    const dropdowns = document.querySelectorAll('.menu-dropdown');

    searchInput.addEventListener('keyup', function () {
        const query = this.value.toLowerCase().trim();

        // MAIN MENU ITEMS
        menuItems.forEach(item => {
            const text = item.innerText.toLowerCase();
            item.style.display = text.includes(query) ? 'flex' : 'none';
        });

        // DROPDOWNS
        dropdowns.forEach(dropdown => {
            const parent = dropdown.querySelector('.dropdown-toggle');
            const children = dropdown.querySelectorAll('.dropdown-content a');

            let found = false;

            children.forEach(child => {
                const text = child.innerText.toLowerCase();
                const match = text.includes(query);

                child.style.display = match ? 'block' : 'none';
                if (match) found = true;
            });

            // show/hide whole dropdown
            if (query === '') {
                dropdown.style.display = 'block';
                children.forEach(c => c.style.display = 'block');
            } else {
                dropdown.style.display = found ? 'block' : 'none';
                dropdown.classList.toggle('open', found);
            }
        });
    });

});

