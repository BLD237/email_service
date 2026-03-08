<?php

require_once __DIR__ . "/base.php";

/**
 * Generate HTML email body for student application confirmation.
 * @param string $name
 * @param string $application_id
 * @param array|null $additional_info keys: matricule, center, field, password
 * @return string HTML body
 */
function application_student_template($name, $application_id, $additional_info = null) {
    $matricule = $additional_info["matricule"] ?? "N/A";
    $center = $additional_info["center"] ?? "N/A";
    $field = $additional_info["field"] ?? "N/A";
    $password = $additional_info["password"] ?? "N/A";

    $content = "
    <p>Dear " . htmlspecialchars($name) . ",</p>

    <p>Thank you for submitting your student application to AFRIQ Northwest. We have successfully received your application and it is currently under review.</p>

    <div style=\"background-color:#fff3cd;padding:15px;border-left:4px solid #ffc107;margin:15px 0;\">
        <strong>Important Information:</strong>
        <ul style=\"margin:10px 0;padding-left:20px;\">
            <li>Your application has been received and assigned a unique matricule</li>
            <li>Please keep this information for your records</li>
            <li>You will be contacted once your application has been reviewed</li>
        </ul>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Application ID</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($application_id) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Matricule</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($matricule) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Center</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($center) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Field of Study</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($field) . "</div>
    </div>

    <div style=\"background-color:#d1ecf1;padding:15px;border-left:4px solid #0c5460;margin:15px 0;\">
        <strong>🔐 Your Access Credentials:</strong>
        <p style=\"margin:10px 0;\">
            <strong>Matricule:</strong> " . htmlspecialchars($matricule) . "<br>
            <strong>Password:</strong> <code style=\"background-color:#fff;padding:5px 10px;border-radius:3px;font-size:14px;\">" . htmlspecialchars($password) . "</code>
        </p>
        <p style=\"margin:10px 0;font-size:13px;\">
            <strong>Important:</strong> Keep these credentials safe. You will need them to access your student portal and view your tuition information.
        </p>
    </div>

    <p style=\"margin-top:20px;\"><strong>Next Steps:</strong></p>
    <ul>
        <li>Your application will be reviewed by our admissions team</li>
        <li>You will receive further communication via email or phone</li>
        <li>Please ensure your contact information is up to date</li>
    </ul>

    <p>If you have any questions, please contact our admissions office.</p>

    <p>Best regards,<br>AFRIQ Northwest Admissions Team</p>
    ";

    return email_template("Student Application Received", $content);
}
