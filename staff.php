<?php

require_once __DIR__ . '/includes/staff-check.php';
require_once __DIR__ . '/data/users/staff-data.php';
require_once __DIR__ . '/data/users/admin-data.php';
require_once __DIR__ . '/data/products-data.php';
require_once __DIR__ . '/data/rentals-data.php';
require_once __DIR__ . '/data/returns-data.php';
require_once __DIR__ . '/includes/flash.php';

function staff_borrowing_rows()
{
    $statusMap = [
        'pending' => 'pending',
        'upcoming' => 'pending',
        'active' => 'approved',
        'completed' => 'approved',
        'cancelled' => 'rejected',
        'rejected' => 'rejected',
    ];

    return array_map(static function ($row) use ($statusMap) {
        return [
            'id' => $row['rental_code'] ?? '',
            'customer' => $row['fullname'] ?? '',
            'equipment' => $row['product_name'] ?? '',
            'startDate' => $row['start_date'] ?? '',
            'endDate' => $row['end_date'] ?? '',
            'amount' => (float) ($row['total_price'] ?? 0),
            'status' => $statusMap[$row['status'] ?? 'pending'] ?? 'pending',
        ];
    }, get_staff_borrowing_rows());
}

function staff_return_rows()
{
    $statusMap = [
        'completed' => 'returned',
        'pending' => 'pending',
        'flagged' => 'damaged',
        'damaged' => 'damaged',
        'overdue' => 'overdue',
    ];

    return array_map(static function ($row) use ($statusMap) {
        return [
            'id' => $row['id'] ?? '',
            'customer' => $row['fullname'] ?? '',
            'equipment' => $row['productName'] ?? '',
            'returnDate' => $row['returnedAt'] ?? $row['createdAt'] ?? '',
            'condition' => $row['condition'] ?? 'good',
            'status' => $statusMap[$row['status'] ?? 'pending'] ?? 'pending',
        ];
    }, get_staff_return_rows());
}

function staff_report_payload()
{
    $rentals = get_all_borrowings();
    $returns = get_all_returns();
    $users = get_admin_users();
    $products = get_admin_products();
    $categories = get_all_categories();

    $dailyRevenue = [];
    $dailyTransactions = [];
    foreach ($rentals as $rental) {
        $day = !empty($rental['created_at']) ? date('Y-m-d', strtotime((string) $rental['created_at'])) : date('Y-m-d');
        $dailyRevenue[$day] = ($dailyRevenue[$day] ?? 0) + (float) ($rental['total_price'] ?? 0);
        $dailyTransactions[$day] = ($dailyTransactions[$day] ?? 0) + 1;
    }
    ksort($dailyRevenue);
    ksort($dailyTransactions);
    $revenueLabels = array_slice(array_keys($dailyRevenue), -7);
    $revenueValues = array_map(static fn($label) => round((float) ($dailyRevenue[$label] ?? 0), 2), $revenueLabels);
    $transactionLabels = array_slice(array_keys($dailyTransactions), -7);
    $transactionValues = array_map(static fn($label) => (int) ($dailyTransactions[$label] ?? 0), $transactionLabels);

    $monthlyUsers = [];
    foreach ($users as $user) {
        $month = !empty($user['created_at']) ? date('Y-m', strtotime((string) $user['created_at'])) : date('Y-m');
        $monthlyUsers[$month] = ($monthlyUsers[$month] ?? 0) + 1;
    }
    ksort($monthlyUsers);
    $userLabels = array_slice(array_keys($monthlyUsers), -6);
    $userValues = array_map(static fn($label) => (int) ($monthlyUsers[$label] ?? 0), $userLabels);

    $inventoryLabels = array_map(static fn($row) => $row['name'] ?? '', $categories);
    $inventoryValues = [];
    foreach ($categories as $category) {
        $count = 0;
        foreach ($products as $product) {
            if (($product['category_id'] ?? null) == ($category['id'] ?? null)) {
                $count++;
            }
        }
        $inventoryValues[] = $count;
    }

    $topProductCounts = [];
    foreach ($rentals as $rental) {
        $name = $rental['product_name'] ?? 'Unknown';
        $topProductCounts[$name] = ($topProductCounts[$name] ?? 0) + 1;
    }
    arsort($topProductCounts);
    $topProductCounts = array_slice($topProductCounts, 0, 5, true);

    $approvalCount = 0;
    foreach ($rentals as $rental) {
        if (in_array($rental['status'] ?? '', ['active', 'completed'], true)) {
            $approvalCount++;
        }
    }
    $approvalRate = count($rentals) > 0 ? round(($approvalCount / count($rentals)) * 100) : 0;
    $returnRate = count($rentals) > 0 ? round((count($returns) / count($rentals)) * 100) : 0;

    $reportRows = [
        'revenue' => array_map(static function ($label) use ($dailyRevenue) {
            return [
                'date' => $label,
                'metric' => 'Daily Revenue',
                'value' => '$' . number_format((float) ($dailyRevenue[$label] ?? 0), 2),
                'change' => '',
                'positive' => true,
            ];
        }, $revenueLabels),
        'users' => array_map(static function ($label) use ($monthlyUsers) {
            return [
                'date' => $label,
                'metric' => 'New Registrations',
                'value' => (string) ($monthlyUsers[$label] ?? 0),
                'change' => '',
                'positive' => true,
            ];
        }, $userLabels),
        'inventory' => array_map(static function ($label, $index) use ($inventoryValues) {
            return [
                'date' => date('Y-m-d'),
                'metric' => $label,
                'value' => (string) ($inventoryValues[$index] ?? 0),
                'change' => '',
                'positive' => true,
            ];
        }, $inventoryLabels, array_keys($inventoryLabels)),
        'transactions' => array_map(static function ($label) use ($dailyTransactions) {
            return [
                'date' => $label,
                'metric' => 'Completed',
                'value' => (string) ($dailyTransactions[$label] ?? 0),
                'change' => '',
                'positive' => true,
            ];
        }, $transactionLabels),
    ];

    return [
        'revenueData' => ['labels' => $revenueLabels, 'values' => $revenueValues],
        'userGrowthData' => ['labels' => $userLabels, 'values' => $userValues],
        'inventoryData' => ['labels' => $inventoryLabels, 'values' => $inventoryValues],
        'transactionVolumeData' => ['labels' => $transactionLabels, 'values' => $transactionValues],
        'topEquipmentData' => ['labels' => array_keys($topProductCounts), 'values' => array_values($topProductCounts)],
        'summary' => [
            'transactions' => count($rentals),
            'revenue' => '$' . number_format(array_sum(array_map(static fn($row) => (float) ($row['total_price'] ?? 0), $rentals)), 2),
            'approvalRate' => $approvalRate . '%',
            'returnRate' => $returnRate . '%',
        ],
        'tables' => $reportRows,
    ];
}

if (false) {
    include __DIR__ . '/pages/staff/dashboard.php';
    include __DIR__ . '/pages/staff/borrowings.php';
    include __DIR__ . '/pages/staff/returns.php';
}

$reportPayload = staff_report_payload();

$html = apply_common_template_transforms(load_embedded_template('staff'));
$html = str_replace(
    '<a href="login.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    '<a href="logout.php" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">',
    $html
);
$html = replace_script_array($html, 'borrowings', staff_borrowing_rows());
$html = replace_script_array($html, 'returns', staff_return_rows());
$html = replace_script_object($html, 'revenueData', $reportPayload['revenueData']);
$html = replace_script_object($html, 'userGrowthData', $reportPayload['userGrowthData']);
$html = replace_script_object($html, 'inventoryData', $reportPayload['inventoryData']);
$html = replace_script_object($html, 'transactionVolumeData', $reportPayload['transactionVolumeData']);
$html = replace_script_object($html, 'topEquipmentData', $reportPayload['topEquipmentData']);
$_reportScript = <<<'SCRIPT'
<script>
window.staffReportPayload = __REPORT_PAYLOAD__;
function approveBorrowing(id) {
  window.location.href = "process/staff-peminjaman-approve.php?rental_code=" + encodeURIComponent(id);
}
function rejectBorrowing(id) {
  window.location.href = "process/staff-peminjaman-reject.php?rental_code=" + encodeURIComponent(id);
}
function markReturned(id) {
  window.location.href = "process/staff-pengembalian-konfirmasi.php?return_code=" + encodeURIComponent(id);
}
function markDamaged(id) {
  window.location.href = "process/staff-pengembalian-konfirmasi.php?return_code=" + encodeURIComponent(id);
}
window.addEventListener("DOMContentLoaded", function () {
  if (!window.staffReportPayload) return;
  window.updateSummaryStats = function () {
    document.getElementById("report-total-transactions").textContent = window.staffReportPayload.summary.transactions;
    document.getElementById("report-total-revenue").textContent = window.staffReportPayload.summary.revenue;
    document.getElementById("report-approval-rate").textContent = window.staffReportPayload.summary.approvalRate;
    document.getElementById("report-return-rate").textContent = window.staffReportPayload.summary.returnRate;
  };
  window.updateReportTable = function (reportType) {
    const tbody = document.getElementById("report-table-body");
    if (!tbody) return;
    const rows = window.staffReportPayload.tables[reportType] || [];
    tbody.innerHTML = rows.map(function (row) {
      return `<tr class="table-row-hover transition-colors">
        <td class="px-6 py-4 text-sm text-neutral-300">${row.date}</td>
        <td class="px-6 py-4 text-sm text-neutral-300">${row.metric}</td>
        <td class="px-6 py-4 text-sm font-semibold text-white">${row.value}</td>
        <td class="px-6 py-4"><span class="text-sm ${row.positive ? 'text-green-400' : 'text-red-400'}">${row.change}</span></td>
      </tr>`;
    }).join("");
  };
  window.exportReport = function (format) {
    const reportType = document.getElementById("report-type").value;
    const rows = window.staffReportPayload.tables[reportType] || [];
    const csvLines = ["Date,Metric,Value,Change"].concat(rows.map(function (row) {
      return [row.date, row.metric, row.value, row.change].join(",");
    }));
    const blob = new Blob([csvLines.join("\\n")], { type: "text/csv;charset=utf-8;" });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = `report-${reportType}-${new Date().toISOString().split("T")[0]}.csv`;
    link.click();
    URL.revokeObjectURL(link.href);
  };
});
</script>
SCRIPT;
$_reportScript = str_replace('__REPORT_PAYLOAD__', json_encode($reportPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), $_reportScript);
$html = inject_before_body_end($html, $_reportScript . page_runtime_bundle($flash_script));

echo $html;
