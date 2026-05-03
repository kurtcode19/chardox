<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark"><i class="fa-solid fa-chart-pie me-3 text-gold"></i>Sales Analysis</h4>
    <div class="d-flex gap-2">
        <button onclick="exportSalesCSV()" class="btn btn-dark rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-file-csv me-2 text-gold"></i> CSV
        </button>
        <button onclick="exportSalesPDF()" class="btn btn-dark rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-file-pdf me-2 text-danger"></i> PDF
        </button>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="admin-card-light shadow-sm">
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" id="startDate" class="form-control" value="<?= date('Y-m-d', strtotime('-7 days')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" id="endDate" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <button onclick="updateSalesData()" class="btn btn-dark w-100 rounded-pill py-2 fw-bold">
                        <i class="fa-solid fa-filter me-2 text-gold"></i> Filter Reports
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="admin-card-light shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Sales Performance Chart</h6>
                <div class="badge-sleek badge-soft-success" id="reportRange">Last 7 Days</div>
            </div>
            <div style="height: 400px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let salesChart = null;

function updateSalesData() {
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    
    document.getElementById('reportRange').textContent = `${start} to ${end}`;
    
    fetch(`<?= site_url('admin/sales/data') ?>?start_date=${start}&end_date=${end}`)
        .then(res => res.json())
        .then(data => {
            renderChart(data);
        });
}

function renderChart(data) {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    if (salesChart) {
        salesChart.destroy();
    }

    // Create Gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(245, 158, 11, 0.4)');
    gradient.addColorStop(1, 'rgba(245, 158, 11, 0)');

    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Sales (₱)',
                data: data.values,
                borderColor: '#F59E0B',
                borderWidth: 3,
                pointBackgroundColor: '#FFF',
                pointBorderColor: '#F59E0B',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#FFF',
                    titleColor: '#000',
                    bodyColor: '#000',
                    titleFont: { weight: 'bold', family: 'Poppins' },
                    bodyFont: { family: 'Poppins' },
                    padding: 15,
                    borderColor: '#f0f0f0',
                    borderWidth: 1,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return '₱ ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f0f0', drawBorder: false },
                    ticks: {
                        font: { family: 'Poppins' },
                        callback: function(value) { return '₱' + value.toLocaleString(); }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Poppins' } }
                }
            }
        }
    });
}

// Initial load
updateSalesData();

function exportSalesCSV() {
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    fetch(`<?= site_url('admin/sales/data') ?>?start_date=${start}&end_date=${end}`)
        .then(res => res.json())
        .then(data => {
            let csvContent = "data:text/csv;charset=utf-8,Date,Sales (PHP)\n";
            data.labels.forEach((label, index) => {
                csvContent += `${label},${data.values[index]}\n`;
            });
            
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `sales_report_${start}_to_${end}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            Swal.fire({
                icon: 'success',
                title: 'CSV Exported',
                text: `Sales report from ${start} to ${end} downloaded.`,
                timer: 2000,
                showConfirmButton: false
            });
        });
}

function exportSalesPDF() {
    const { jsPDF } = window.jspdf;
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    
    fetch(`<?= site_url('admin/sales/data') ?>?start_date=${start}&end_date=${end}`)
        .then(res => res.json())
        .then(data => {
            const doc = new jsPDF();
            
            // Header
            doc.setFontSize(20);
            doc.setTextColor(0);
            doc.text("Jer's Burger - Sales Analysis Report", 14, 22);
            
            doc.setFontSize(11);
            doc.setTextColor(100);
            doc.text(`Period: ${start} to ${end}`, 14, 30);
            doc.text(`Generated on: ${new Date().toLocaleString()}`, 14, 36);
            
            // Table
            const tableData = data.labels.map((label, index) => [label, `PHP ${data.values[index].toLocaleString()}`]);
            
            doc.autoTable({
                startY: 45,
                head: [['Date', 'Total Sales']],
                body: tableData,
                theme: 'striped',
                headStyles: { fillColor: [0, 0, 0], textColor: [245, 158, 11] },
                alternateRowStyles: { fillColor: [255, 249, 240] }
            });
            
            // Summary
            const total = data.values.reduce((a, b) => a + b, 0);
            const finalY = doc.lastAutoTable.finalY;
            doc.setFontSize(14);
            doc.setTextColor(0);
            doc.text(`Total Period Sales: PHP ${total.toLocaleString()}`, 14, finalY + 15);
            
            doc.save(`sales_report_${start}_to_${end}.pdf`);
            
            Swal.fire({
                icon: 'success',
                title: 'PDF Exported',
                text: `Professional report for ${start} to ${end} downloaded.`,
                timer: 2000,
                showConfirmButton: false
            });
        });
}
</script>
<?= $this->endSection() ?>
