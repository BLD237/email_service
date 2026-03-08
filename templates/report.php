<?php

require_once __DIR__ . "/base.php";

/**
 * Generate HTML email body for daily report (AFRIQ NW design).
 * @param string $report_date
 * @param int $total_requests
 * @param int $unique_users
 * @param int $successful_requests
 * @param int $failed_requests
 * @param string|null $report_url
 * @return string HTML body
 */
function report_template($report_date, $total_requests, $unique_users, $successful_requests, $failed_requests, $report_url = null) {
    $success_rate = $total_requests > 0
        ? round(($successful_requests / $total_requests) * 100, 1)
        : 0;

    $report_link = $report_url
        ? "<p><a href=\"" . htmlspecialchars($report_url) . "\" style=\"display:inline-block;padding:10px 20px;background-color:#0066CC;color:white;text-decoration:none;border-radius:5px;margin-top:10px;\">View Full Report</a></p>"
        : "";

    $content = "
    <h2>Summary Statistics</h2>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Total Requests</div>
        <div style=\"font-size:24px;color:#0066CC;margin-top:5px;\">" . number_format($total_requests) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Unique Users</div>
        <div style=\"font-size:24px;color:#0066CC;margin-top:5px;\">" . (int) $unique_users . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Successful Requests</div>
        <div style=\"font-size:24px;color:#0066CC;margin-top:5px;\">" . number_format($successful_requests) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Failed Requests</div>
        <div style=\"font-size:24px;color:#0066CC;margin-top:5px;\">" . number_format($failed_requests) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Success Rate</div>
        <div style=\"font-size:24px;color:#0066CC;margin-top:5px;\">{$success_rate}%</div>
    </div>

    <p style=\"margin-top:20px;\">
        This is an automated daily activity report for " . htmlspecialchars($report_date) . ".
        The detailed report has been generated and is available for download.
    </p>

    $report_link
    ";

    return email_template("Daily Activity Report", $content);
}
