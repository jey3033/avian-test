console.log('dashboard.js loaded');
let trendChart;
let statusChart;
let machineChart;

loadDashboard();

function loadDashboard(){
    showLoading();
    $.get('/api/dashboard').done(function (res) {
        updateSummary(res.summary);
        createTrendChart(res.trend_7_days);
        createStatusChart(res.status_breakdown);
        createMachineChart(res.top_machines);
        populateMachineTable(res.top_machines);
    })
    .always(function () {
        hideLoading();
    });
}

function updateSummary(summary) {
    $('#total_machine').text( Number(summary.total_machines).toLocaleString('id-ID'));
    $('#running_order').text( Number(summary.running_orders).toLocaleString('id-ID'));
    $('#finished_order').text( Number(summary.finished_orders).toLocaleString('id-ID'));
    $('#achievement').text( Number(summary.achievement).toLocaleString('id-ID') + '%');
    $('#good_qty').text( Number(summary.today_good).toLocaleString('id-ID'));
    $('#reject_qty').text( Number(summary.today_reject).toLocaleString('id-ID'));
}

function createTrendChart(data) {
    if (trendChart)
        trendChart.destroy();
    trendChart = new Chart(
        document.getElementById('trendChart'),
        {
            type: 'line',
            data: {
                labels: data.map(x => x.production_date),
                datasets: [
                    {
                        label: 'Good Qty',
                        data: data.map(x => x.good_qty)
                    },
                    {
                        label: 'Reject Qty',
                        data: data.map(x => x.reject_qty)
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        }
    );
}

function createStatusChart(data) {
    if (statusChart)
        statusChart.destroy();
    statusChart = new Chart(
        document.getElementById('statusChart'),
        {
            type: 'doughnut',
            data: {
                labels: Object.keys(data),
                datasets: [
                    {
                        data: Object.values(data)
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        }
    );
}

function createMachineChart(data) {
    if (machineChart)
        machineChart.destroy();

    machineChart = new Chart(
        document.getElementById('machineChart'),
        {
            type: 'bar',
            data: {
                labels: data.map(x => x.machine_name),
                datasets: [
                    {
                        label: 'Good Qty',
                        data: data.map(x => x.good_qty)
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        }
    );
}

function populateMachineTable(data) {
    let html = '';

    data.forEach(function(machine) {
        html += `
            <tr class="border-b">
                <td class="border border-gray-300 px-4 py-3">${machine.machine_name}</td>
                <td class="border border-gray-300 px-4 py-3 text-center">${Number(machine.good_qty).toLocaleString('id-ID')}</td>
                <td class="border border-gray-300 px-4 py-3 text-center">${Number(machine.achievement).toLocaleString('id-ID')}%</td>
            </tr>
        `;
    });
    $('#machineTable').html(html);
}

function showLoading() {
    console.log($('#loadingSpinner').attr('class'));
    $('#loadingSpinner').removeClass('hidden').addClass('flex');
}

function hideLoading() {
    $('#loadingSpinner').removeClass('flex').addClass('hidden');
}