<?php

require_once __DIR__ . "/base.php";

/**
 * Generate HTML email body for tutor application confirmation.
 * @param string $name
 * @param string $application_id
 * @param array|null $additional_info keys: department_of_choice, academic_field
 * @return string HTML body
 */
function application_tutor_template($name, $application_id, $additional_info = null) {
    $department = $additional_info["department_of_choice"] ?? "N/A";
    $academic_field = $additional_info["academic_field"] ?? "N/A";

    $content = "
    <p>Dear " . htmlspecialchars($name) . ",</p>

    <p>Thank you for your interest in becoming a tutor at AFRIQ Northwest. We have successfully received your application and it is currently under review.</p>

    <div style=\"background-color:#fff3cd;padding:15px;border-left:4px solid #ffc107;margin:15px 0;\">
        <strong>Application Status:</strong>
        <ul style=\"margin:10px 0;padding-left:20px;\">
            <li>Your application status is: <strong>Pending Review</strong></li>
            <li>Our team will review your application and qualifications</li>
            <li>You will be notified of the decision via email</li>
        </ul>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Application ID</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($application_id) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Department of Choice</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($department) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Academic Field</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($academic_field) . "</div>
    </div>

    <p style=\"margin-top:20px;\"><strong>Next Steps:</strong></p>
    <ul>
        <li>Your application will be reviewed by our academic team</li>
        <li>We will assess your qualifications and experience</li>
        <li>You will receive an email notification once a decision has been made</li>
        <li>If approved, you will receive further instructions</li>
    </ul>

    <p>We appreciate your interest in joining our team and will get back to you as soon as possible.</p>

    <p>Best regards,<br>AFRIQ Northwest Academic Team</p>
    ";

    return email_template("Tutor Application Received", $content);
}
