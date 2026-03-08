# AFRIQ Northwest Email Microservice

PHP email microservice (AFRIQ NW design). Sends general emails, OTP, notifications, report emails, application confirmations, and support-conversation notifications.

## Structure

```
email_service/
├── api/
│   ├── send.php                    # General emails
│   ├── otp.php                     # OTP emails
│   ├── notification.php            # Notifications
│   ├── report.php                  # Report emails (stats or body + optional attachment)
│   ├── application-confirmation.php  # Student/tutor application confirmation
│   ├── support-conversation.php    # New support conversation (to admin)
│   ├── contact.php                 # Contact form – Send Us a Message
│   └── mail_helper.php             # MIME helper for attachments
├── templates/
│   ├── base.php
│   ├── otp.php
│   ├── notification.php
│   ├── report.php
│   ├── application_student.php
│   ├── application_tutor.php
│   ├── support_conversation.php
│   └── contact.php
├── index.php
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
└── README.md
```

## Server setup

```bash
apt update
apt install php php-cli php-curl php-mbstring -y
```

## Deploy

### Option 1: PHP directly

```bash
cd /opt/email-service   # or your path
php -S 0.0.0.0:9001
```

### Option 2: Docker

```bash
# Build and run with Docker Compose
docker compose up -d --build

# Or build image only
docker build -t deepxlabs/email-service:latest .

# Run container
docker run -d -p 9001:9001 --name email-service deepxlabs/email-service:latest
```

**Push to Docker Hub**

```bash
# Log in (use your Docker Hub username)
docker login

# Tag with your username (replace YOUR_USERNAME with your Docker Hub username)
docker build -t YOUR_USERNAME/email-service:latest .
docker tag YOUR_USERNAME/email-service:latest YOUR_USERNAME/email-service:1.0

# Push
docker push YOUR_USERNAME/email-service:latest
docker push YOUR_USERNAME/email-service:1.0
```

Update `image:` in `docker-compose.yml` to `YOUR_USERNAME/email-service:latest` if you use your own repo.

API base: `http://SERVER-IP:9001`

## Endpoints

All expect **POST** with **Content-Type: application/json**.

Every endpoint accepts optional **`from_email`** and **`from_name`** (default: `admin@afriqcm.com` / `AFRIQ NW System`). Each endpoint has a **to** (or equivalent) for the recipient.

### 1. General send — `/api/send.php`

```json
{
  "to": "user@example.com",
  "subject": "Subject",
  "message": "<html>...</html>",
  "from_email": "optional@example.com",
  "from_name": "Optional Sender Name"
}
```

### 2. OTP — `/api/otp.php`

```json
{
  "to": "user@example.com",
  "otp": "483920",
  "from_email": "optional",
  "from_name": "optional"
}
```

### 3. Notification — `/api/notification.php`

```json
{
  "to": "user@example.com",
  "message": "Your payment was successful",
  "from_email": "optional",
  "from_name": "optional"
}
```

### 4. Report — `/api/report.php`

**Option A – generate from stats**

```json
{
  "recipients": ["admin@example.com"],
  "report_date": "2025-03-06",
  "total_requests": 1250,
  "unique_users": 89,
  "successful_requests": 1200,
  "failed_requests": 50,
  "report_url": "https://reports.example.com/daily/2025-03-06",
  "subject": "Optional custom subject",
  "attachment_base64": "base64...",
  "attachment_filename": "report.pdf",
  "from_email": "optional",
  "from_name": "optional"
}
```

**Option B – pre-built body**

```json
{
  "recipients": ["admin@example.com"],
  "subject": "Daily Report",
  "body": "<html>...</html>",
  "attachment_base64": "optional",
  "attachment_filename": "optional",
  "from_email": "optional",
  "from_name": "optional"
}
```

**To:** `recipients` (array or single) or `to`. Optional: `subject`, `attachment_base64`, `attachment_filename`, `from_email`, `from_name`.

### 5. Application confirmation — `/api/application-confirmation.php`

**Student**

```json
{
  "recipient_email": "student@example.com",
  "recipient_name": "Jane Doe",
  "application_type": "student",
  "application_id": "APP-2025-001",
  "additional_info": {
    "matricule": "MAT-12345",
    "center": "Main Campus",
    "field": "Computer Science",
    "password": "tempPass123"
  }
}
```

**Tutor**

```json
{
  "recipient_email": "tutor@example.com",
  "recipient_name": "John Smith",
  "application_type": "tutor",
  "application_id": "TUT-2025-001",
  "additional_info": {
    "department_of_choice": "Mathematics",
    "academic_field": "Applied Math"
  },
  "from_email": "optional",
  "from_name": "optional"
}
```

**To:** `recipient_email`. Optional: `from_email`, `from_name`.

### 6. Support conversation notification — `/api/support-conversation.php`

Sends an email to the admin when a new support conversation is started.

```json
{
  "admin_email": "support@example.com",
  "visitor_email": "visitor@example.com",
  "reply_base_url": "https://admin.afriqcm.com",
  "from_email": "optional",
  "from_name": "optional"
}
```

**To:** `admin_email`. Optional: `reply_base_url`, `from_email`, `from_name`.

### 7. Contact form – Send Us a Message — `/api/contact.php`

Sends the contact form submission to your inbox. Reply-To is set to the sender’s email.

**Required:** `first_name`, `last_name`, `email`, `subject`, `message`  
**Optional:** `phone`, `inquiry_type` (e.g. "General Inquiry"), `to` (recipient inbox, default: `admin@afriqcm.com`)

```json
{
  "first_name": "Jane",
  "last_name": "Doe",
  "email": "jane@example.com",
  "phone": "+1 234 567 8900",
  "inquiry_type": "General Inquiry",
  "subject": "Partnership question",
  "message": "Tell us more about your inquiry...",
  "to": "support@afriqcm.com",
  "from_email": "optional",
  "from_name": "optional"
}
```

**To:** `to` (default: `admin@afriqcm.com`). Reply-To is set to the sender’s email. Optional: `from_email`, `from_name`.

## Test (curl)

```bash
# OTP
curl -X POST http://localhost:9001/api/otp.php \
  -H "Content-Type: application/json" \
  -d '{"to":"your@gmail.com","otp":"483920"}'

# Report (generated from stats)
curl -X POST http://localhost:9001/api/report.php \
  -H "Content-Type: application/json" \
  -d '{"recipients":["admin@example.com"],"report_date":"2025-03-06","total_requests":100,"unique_users":10,"successful_requests":95,"failed_requests":5}'

# Application confirmation (student)
curl -X POST http://localhost:9001/api/application-confirmation.php \
  -H "Content-Type: application/json" \
  -d '{"recipient_email":"student@example.com","recipient_name":"Jane","application_type":"student","application_id":"APP-001","additional_info":{"matricule":"M1","center":"Campus","field":"CS","password":"pwd"}}'

# Support conversation
curl -X POST http://localhost:9001/api/support-conversation.php \
  -H "Content-Type: application/json" \
  -d '{"admin_email":"admin@example.com","visitor_email":"user@example.com"}'

# Contact form (Send Us a Message)
curl -X POST http://localhost:9001/api/contact.php \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Jane","last_name":"Doe","email":"jane@example.com","subject":"Partnership","message":"Tell us more...","inquiry_type":"General Inquiry"}'
```

## Python examples

```python
import requests
import base64

BASE = "http://mail.afriqcm.com:9001"

# OTP
requests.post(f"{BASE}/api/otp.php", json={"to": "user@gmail.com", "otp": "583201"})

# Notification
requests.post(f"{BASE}/api/notification.php", json={
    "to": "user@gmail.com",
    "message": "Your payment was successful"
})

# Report (from stats)
requests.post(f"{BASE}/api/report.php", json={
    "recipients": ["admin@afriqcm.com"],
    "report_date": "2025-03-06",
    "total_requests": 1250,
    "unique_users": 89,
    "successful_requests": 1200,
    "failed_requests": 50,
    "report_url": "https://reports.afriqcm.com/daily/2025-03-06"
})

# Report with attachment (optional)
with open("report.pdf", "rb") as f:
    b64 = base64.b64encode(f.read()).decode()
requests.post(f"{BASE}/api/report.php", json={
    "recipients": ["admin@afriqcm.com"],
    "report_date": "2025-03-06",
    "total_requests": 100,
    "unique_users": 10,
    "successful_requests": 95,
    "failed_requests": 5,
    "attachment_base64": b64,
    "attachment_filename": "report.pdf"
})

# Application confirmation (student)
requests.post(f"{BASE}/api/application-confirmation.php", json={
    "recipient_email": "student@example.com",
    "recipient_name": "Jane Doe",
    "application_type": "student",
    "application_id": "APP-2025-001",
    "additional_info": {
        "matricule": "MAT-12345",
        "center": "Main Campus",
        "field": "Computer Science",
        "password": "tempPass123"
    }
})

# Application confirmation (tutor)
requests.post(f"{BASE}/api/application-confirmation.php", json={
    "recipient_email": "tutor@example.com",
    "recipient_name": "John Smith",
    "application_type": "tutor",
    "application_id": "TUT-2025-001",
    "additional_info": {
        "department_of_choice": "Mathematics",
        "academic_field": "Applied Math"
    }
})

# New support conversation
requests.post(f"{BASE}/api/support-conversation.php", json={
    "admin_email": "support@afriqcm.com",
    "visitor_email": "visitor@example.com",
    "reply_base_url": "https://admin.afriqcm.com"
})

# Contact form (Send Us a Message)
requests.post(f"{BASE}/api/contact.php", json={
    "first_name": "Jane",
    "last_name": "Doe",
    "email": "jane@example.com",
    "phone": "+1 234 567 8900",
    "inquiry_type": "General Inquiry",
    "subject": "Partnership question",
    "message": "Tell us more about your inquiry...",
    "to": "support@afriqcm.com"
})
```

## Note

Emails are sent via PHP `mail()`. Configure your server MTA (e.g. Postfix, SendGrid SMTP) for delivery. Default `From`: `AFRIQ NW System <admin@afriqcm.com>`.
