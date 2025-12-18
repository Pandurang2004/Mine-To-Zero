// Simulating fetching year data from a backend/database (replace with actual API calls)
const yearsAvailable = [2024, 2025, 2026];  // This will be dynamically fetched from the backend in real scenario

// Populate Year Dropdown
const yearSelect = document.getElementById("yearSelect");
yearsAvailable.forEach((year) => {
    const option = document.createElement("option");
    option.value = year;
    option.textContent = year;
    yearSelect.appendChild(option);
});

// Populate Month List
const monthList = document.getElementById("monthList");
const months = [
    "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"
];

months.forEach((month) => {
    const listItem = document.createElement("li");
    listItem.textContent = month;
    listItem.addEventListener("click", () => fetchDataForMonthAndYear(yearSelect.value, month));
    monthList.appendChild(listItem);
});

// Fetch Data for Selected Month and Year
    function fetchDataForMonthAndYear(year, month) {
        fetch(`http://localhost/WEBSITE/getData.php?year=${year}&month=${month}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert("Error: " + data.error);
                    return;
                }
    
                // Use the fetched data
                console.log("Fetched data:", data);
                updateDashboard(data, year, month);
                updateGraph(data);
            })
            .catch(error => console.error("Fetch error:", error));
    
    

    updateDashboard(fetchedData, year, month);
    updateGraph(fetchedData);
}

// Update Dashboard with Fetched Data
function updateDashboard(data, year, month) {
    document.getElementById("selectedYearMonth").textContent = `${month} ${year}`;
    document.getElementById("excavationConsumption").textContent = data.excavation + " tCO₂e";
    document.getElementById("transportation").textContent = data.transportation + " tCO₂e";
    document.getElementById("energyConsumption").textContent = data.energyConsumption + " tCO₂e";
    document.getElementById("wasteProduction").textContent = data.wasteProduction + " tCO₂e";
}

// Update Graph with Fetched Data
// Update Graph with Fetched Data
function updateGraph(data) {
    const ctx = document.getElementById('carbonChart').getContext('2d');

    // Only destroy the chart if it's a real Chart instance
    if (window.carbonChart instanceof Chart) {
        window.carbonChart.destroy();
    }

    window.carbonChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Excavation', 'Transportation', 'Energy Consumption', 'Waste Production'],
            datasets: [{
                label: 'Carbon Data (tCO₂e)',
                data: [data.excavation, data.transportation, data.energyConsumption, data.wasteProduction],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(43, 248, 1, 0.2)'

                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgb(0, 254, 13)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}
