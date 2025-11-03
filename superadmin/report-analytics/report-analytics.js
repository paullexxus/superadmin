
const ctxRevenue = document.getElementById('revenueTrendsChart').getContext('2d');
const ctxLocations = document.getElementById('locationsChart').getContext('2d');
let revenueChart, locationChart;

// Fetch and render Revenue Trends
function loadRevenueData(period = 7) {
    fetch(`report-analytics.php?action=revenue&period=${period}`)
    .then(res => res.json())
    .then(data => {
        if (revenueChart) revenueChart.destroy();
        revenueChart = new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: data.map((_, i) => `Day ${i+1}`),
                datasets: [{
                    label: 'Revenue ($)',
                    data: data,
                    borderColor: '#007bff',
                    tension: 0.3
                }]
            },
            options: { responsive: true }
        });
    });
}

// Fetch and render Top Locations
function loadLocations() {
    fetch('report-analytics.php?action=locations')
    .then(res => res.json())
    .then(data => {
        if (locationChart) locationChart.destroy();
        locationChart = new Chart(ctxLocations, {
            type: 'doughnut',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    data: Object.values(data),
                    backgroundColor: ['#007bff','#28a745','#ffc107','#17a2b8','#dc3545']
                }]
            }
        });
    });
}

document.getElementById('reportTimePeriod').addEventListener('change', e => {
    loadRevenueData(e.target.value);
});


function applyListingFilters() {
    const status = document.getElementById('listingStatusFilter').value;
    const type = document.getElementById('listingTypeFilter').value;
    const search = document.getElementById('listingSearchFilter').value.toLowerCase();
  
    const filteredListings = listingsData.filter(listing => {
      const matchesStatus = status === 'all' || listing.status === status;
      const matchesType = type === 'all' || listing.type.toLowerCase() === type;
      const matchesSearch =
        listing.name.toLowerCase().includes(search) ||
        listing.id.toLowerCase().includes(search);
      return matchesStatus && matchesType && matchesSearch;
    });
  
    renderListingsTable(filteredListings);
  }
  
// Initialize charts
loadRevenueData();
loadLocations();
