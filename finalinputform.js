document.addEventListener('DOMContentLoaded', function() {
    // Form navigation
    const sections = document.querySelectorAll('.form-section');
    const progressBar = document.getElementById('formProgress');
    let currentSection = 0;
    
    // Initialize first section
    showSection(currentSection);
    
    // Next button click handler
    document.querySelectorAll('.next-section').forEach(button => {
        button.addEventListener('click', function() {
            if (validateCurrentSection()) {
                currentSection++;
                showSection(currentSection);
                updateProgressBar();
            }
        });
    });
    
    // Previous button click handler
    document.querySelectorAll('.prev-section').forEach(button => {
        button.addEventListener('click', function() {
            currentSection--;
            showSection(currentSection);
            updateProgressBar();
        });
    });
    
    // Calculate button click handler
    document.getElementById('calculateBtn').addEventListener('click', function() {
        if (validateCurrentSection()) {
            calculateFootprint();
            currentSection++;
            showSection(currentSection);
            updateProgressBar();
        }
    });
    
    // Show specific section
    function showSection(index) {
        sections.forEach((section, i) => {
            section.classList.toggle('active', i === index);
        });
    }
    
    // Update progress bar
    function updateProgressBar() {
        const progress = (currentSection / (sections.length - 1)) * 100;
        progressBar.style.width = `${progress}%`;
        progressBar.setAttribute('aria-valuenow', progress);
    }
    
    // Validate current section before proceeding
    function validateCurrentSection() {
        const currentSectionElement = sections[currentSection];
        const inputs = currentSectionElement.querySelectorAll('input[required], select[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        // Special validation for transportation section (at least 1 vehicle required)
        if (currentSectionElement.id === 'section-transport') {
            const vehicle1Type = document.getElementById('vehicleType1').value;
            if (!vehicle1Type) {
                document.getElementById('vehicleType1').classList.add('is-invalid');
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Calculate carbon footprint
    function calculateFootprint() {
        // Get input values
        const electricity = parseFloat(document.getElementById('electricity').value) || 0;
        const naturalGas = parseFloat(document.getElementById('naturalGas').value) || 0;
        const heatingOil = parseFloat(document.getElementById('heatingOil').value) || 0;
        const propane = parseFloat(document.getElementById('propane').value) || 0;
        const transportationPreferences = document.getElementById('transportationPreferences').value.toLowerCase();
        const fuelExpenditure = parseFloat(document.getElementById('fuelExpenditure').value) || 0;
        const wasteGenerated = parseFloat(document.getElementById('wasteGenerated').value) || 0;
        const recyclingPercentage = parseFloat(document.getElementById('recycling').value) || 0;
        
        // 1) Energy Emissions
        const energyEmissions = (electricity * 0.5) + (naturalGas * 53.001) + (heatingOil * 12.004) + (propane * 5.7606);
        
        // 2) Waste Production
        const wasteProduction = (wasteGenerated * 0.4539) - (recyclingPercentage * 1.5);
        
        // 3) Transportation - UPDATED FOR MULTIPLE VEHICLES
        const transportEmissionsMap = {
            'dumper': { diesel: 70.5 },
            'excavator': { diesel: 55.4 },
            'jcb': { diesel: 55.4 },
            'haul truck': { diesel: 120.7 },
            'belt conveyer': { diesel: 5.2 },
            'two wheelers': { petrol: 0.3 }
        };
        
        let transportation = 0;
        
        // Calculate emissions for each vehicle (1-6)
        for (let i = 1; i <= 6; i++) {
            const vehicleType = document.getElementById(`vehicleType${i}`).value.toLowerCase();
            const milesDriven = parseFloat(document.getElementById(`milesDriven${i}`).value) || 0;
            const fuelType = document.getElementById(`fuelType${i}`).value.toLowerCase();
            
            if (vehicleType && milesDriven > 0) {
                const fuelEmissionFactor = transportEmissionsMap[vehicleType]?.[fuelType] || 0;
                transportation += milesDriven * fuelEmissionFactor;
            }
        }
        
        // 4) Excavation
        const excavationMap = {
            petrol: 16,
            diesel: 3.25,
            ev: 1.1
        };
        const excavation = excavationMap[transportationPreferences] * fuelExpenditure;
        
        // 5) Total Emission
        const totalEmission = energyEmissions + wasteProduction + transportation + excavation;
        
        // Update UI with results
        updateResultsUI(energyEmissions, transportation, excavation, wasteProduction, totalEmission);
        
        // Set hidden field values
        document.getElementById('energyEmissions').value = energyEmissions.toFixed(2);
        document.getElementById('wasteProduction').value = wasteProduction.toFixed(2);
        document.getElementById('transportation').value = transportation.toFixed(2);
        document.getElementById('excavation').value = excavation.toFixed(2);
        document.getElementById('totalEmission').value = totalEmission.toFixed(2);
    }
    
    // Update results UI
    function updateResultsUI(energy, transport, excavation, waste, total) {
        // Update values
        document.getElementById('energyResult').textContent = `${energy.toFixed(2)} kg CO₂`;
        document.getElementById('transportResult').textContent = `${transport.toFixed(2)} kg CO₂`;
        document.getElementById('excavationResult').textContent = `${excavation.toFixed(2)} kg CO₂`;
        document.getElementById('wasteResult').textContent = `${waste.toFixed(2)} kg CO₂`;
        document.getElementById('totalResult').textContent = `${total.toFixed(2)} kg CO₂`;
        
        // Calculate percentages for progress bars
        const maxValue = Math.max(energy, transport, excavation, waste, total);
        const energyPercent = (energy / maxValue) * 100;
        const transportPercent = (transport / maxValue) * 100;
        const excavationPercent = (excavation / maxValue) * 100;
        const wastePercent = (waste / maxValue) * 100;
        
        // Update progress bars
        document.getElementById('energyProgress').style.width = `${energyPercent}%`;
        document.getElementById('transportProgress').style.width = `${transportPercent}%`;
        document.getElementById('excavationProgress').style.width = `${excavationPercent}%`;
        document.getElementById('wasteProgress').style.width = `${wastePercent}%`;
        
        // Add comparison text
        const averageEmission = 16000; // Average annual per capita emission in kg
        const comparison = total > averageEmission ? 'higher' : 'lower';
        document.getElementById('comparisonText').textContent = 
            `Your carbon footprint is ${comparison} than the average person's annual emission of ${averageEmission} kg CO₂.`;
    }
    
    // Real-time validation and vehicle input handling
    document.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
            }
            
            // Enable/disable mileage and fuel inputs based on vehicle selection
            if (this.id.startsWith('vehicleType') && this.id !== 'vehicleType1') {
                const vehicleNum = this.id.replace('vehicleType', '');
                const milesInput = document.getElementById(`milesDriven${vehicleNum}`);
                const fuelSelect = document.getElementById(`fuelType${vehicleNum}`);
                
                if (this.value && this.value !== 'None') {
                    milesInput.disabled = false;
                    fuelSelect.disabled = false;
                } else {
                    milesInput.disabled = true;
                    fuelSelect.disabled = true;
                    milesInput.value = '';
                    fuelSelect.value = '';
                }
            }
        });
    });

    // Form submission handler
    document.getElementById('carbonFootprintForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Submit form via AJAX
        fetch('humanform.php', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                // Optionally redirect or reset form
                // window.location.href = 'success.html';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('An error occurred: ' + error);
        });
    });

    // Explore Pathways button handler
    document.getElementById('explorePathwaysBtn').addEventListener('click', function() {
        // First ensure the form is calculated
        if (document.getElementById('totalEmission').value === '') {
            alert('Please calculate your carbon footprint first');
            return;
        }

        // Store the results in localStorage to pass to the exploration page
        localStorage.setItem('carbonFootprintData', JSON.stringify({
            energyEmissions: document.getElementById('energyEmissions').value,
            transportation: document.getElementById('transportation').value,
            excavation: document.getElementById('excavation').value,
            wasteProduction: document.getElementById('wasteProduction').value,
            totalEmission: document.getElementById('totalEmission').value
        }));
        
        // Redirect to exploration page
        window.location.href = 'exploration.html';
    });
});