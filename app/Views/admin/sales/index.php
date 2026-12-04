<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="font-display fw-bold text-dark mb-0" style="font-size: 1.9rem;">Sales Reports</h2>
        <p class="text-muted small mb-0">Review completed order revenue and export CSV or PDF reports.</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="exportSalesCSV()" class="btn btn-light rounded-pill px-4">
            <i class="fa-solid fa-file-csv me-2 text-success"></i> Export CSV
        </button>
        <button onclick="exportSalesPDF()" class="btn btn-brand rounded-pill px-4">
            <i class="fa-solid fa-file-pdf me-2"></i> Export PDF
        </button>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="bento-card">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div class="segmented-track" id="sales-presets">
                    <button type="button" class="segmented-btn active" onclick="applyPreset(7, this)">7D</button>
                    <button type="button" class="segmented-btn" onclick="applyPreset(14, this)">14D</button>
                    <button type="button" class="segmented-btn" onclick="applyPreset(30, this)">30D</button>
                </div>
                <div class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label class="form-label mb-1">Start Date</label>
                        <input type="date" id="startDate" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('-7 days')) ?>">
                    </div>
                    <div>
                        <label class="form-label mb-1">End Date</label>
                        <input type="date" id="endDate" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                    </div>
                    <button onclick="updateSalesData()" class="btn btn-brand btn-sm rounded-3 px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-filter me-1"></i> Apply
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-display fw-bold text-dark mb-0" style="font-size: 1.4rem;">Revenue Trend</h5>
                <div class="badge-sleek badge-soft-success" id="reportRange">Last 7 Days</div>
            </div>
            <div style="height: 380px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.6.0/jspdf.plugin.autotable.min.js"></script>
<script>
let salesChart = null;

function fetchSalesData(start, end) {
    const params = new URLSearchParams({ start_date: start, end_date: end });
    return fetch(`<?= site_url('admin/sales/data') ?>?${params.toString()}`)
        .then(res => res.json().then(data => {
            if (!res.ok) {
                throw new Error(data.message || 'Failed to load sales data.');
            }
            return data;
        }));
}

function applyPreset(days, btn) {
    document.querySelectorAll('#sales-presets .segmented-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const end = new Date();
    const start = new Date();
    start.setDate(end.getDate() - days);
    document.getElementById('startDate').value = start.toISOString().slice(0, 10);
    document.getElementById('endDate').value = end.toISOString().slice(0, 10);
    updateSalesData();
}

function updateSalesData() {
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;

    fetchSalesData(start, end)
        .then(data => {
            document.getElementById('reportRange').textContent = `${start} to ${end}`;
            renderChart(data);
        })
        .catch(err => {
            Swal.fire('Error', err.message || 'Could not load sales data.', 'error');
        });
}

function renderChart(data) {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    if (salesChart) {
        salesChart.destroy();
    }

    // Create Gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(214, 35, 0, 0.25)');
    gradient.addColorStop(1, 'rgba(214, 35, 0, 0)');

    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Sales (₱)',
                data: data.values,
                borderColor: '#D62300',
                borderWidth: 3,
                pointBackgroundColor: '#FFF',
                pointBorderColor: '#D62300',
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
    fetchSalesData(start, end)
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
        })
        .catch(err => {
            Swal.fire('Error', err.message || 'Failed to export CSV.', 'error');
        });
}

function exportSalesPDF() {
    const { jsPDF } = window.jspdf;
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    
    fetchSalesData(start, end)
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
        })
        .catch(err => {
            Swal.fire('Error', err.message || 'Failed to export PDF.', 'error');
        });
}
</script>
<?= $this->endSection() ?>
