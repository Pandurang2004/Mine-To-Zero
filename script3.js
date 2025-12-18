// Simulated Dynamic Data for All 12 Months
const carbonData = [
    { month: "January", emissions: 12000, transportation: 4500, energy: 6000 },
    { month: "February", emissions: 11000, transportation: 4300, energy: 5700 },
    { month: "March", emissions: 10500, transportation: 4000, energy: 5500 },
    { month: "April", emissions: 9800, transportation: 3900, energy: 5200 },
    { month: "May", emissions: 9500, transportation: 3700, energy: 5100 },
    { month: "June", emissions: 9300, transportation: 3600, energy: 5000 },
    { month: "July", emissions: 9100, transportation: 3500, energy: 4800 },
    { month: "August", emissions: 8900, transportation: 3400, energy: 4600 },
    { month: "September", emissions: 8800, transportation: 3300, energy: 4500 },
    { month: "October", emissions: 8600, transportation: 3200, energy: 4400 },
    { month: "November", emissions: 8500, transportation: 3100, energy: 4300 },
    { month: "December", emissions: 8300, transportation: 3000, energy: 4200 }
];

// Populate Sidebar Month List
const monthList = document.getElementById("monthList");

carbonData.forEach((data, index) => {
    const listItem = document.createElement("li");
    listItem.textContent = data.month;
    listItem.addEventListener("click", () => updateDashboard(index));
    monthList.appendChild(listItem);
});

// Function to Update Dashboard Based on Selected Month
function updateDashboard(index) {
    const selectedData = carbonData[index];

    document.getElementById("totalEmissions").textContent = selectedData.emissions + " tCO₂e";
    document.getElementById("transportation").textContent = selectedData.transportation + " tCO₂e";
    document.getElementById("energyConsumption").textContent = selectedData.energy + " tCO₂e";
}
