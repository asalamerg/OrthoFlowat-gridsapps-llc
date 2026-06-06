# Survey API Documentation

This document outlines the API endpoints for the Survey module.

## Base URL
All routes are prefixed with `/api`.

---

### 1. GET Survey Details
Retrieves the survey structure, settings, and questions.

**Endpoint:** `GET /surveys/{slug}`

**Parameters:**
- `slug` (URL Parameter): The unique slug of the survey.

**Headers:**
- `Accept: application/json`
- `Authorization: Bearer {token}` (Optional, but required if survey requires login)

**Response (200 OK):**
```json
{
    "success": true,
    "survey": {
        "id": 1,
        "title": "Customer Satisfaction",
        "description": "Please rate our service",
        "slug": "customer-satisfaction-x8s7d",
        "show_progress": true,
        "questions": [
            {
                "id": 10,
                "type": "text",
                "label": "What is your name?",
                "is_required": true,
                "order": 1
            },
            {
                "id": 11,
                "type": "radio",
                "label": "How likely are you to recommend us?",
                "options": [
                    { "id": 5, "label": "Very Likely", "value": "5" },
                    { "id": 6, "label": "Likely", "value": "4" }
                ]
            }
        ]
    }
}
```

**Error Responses:**
- `404 Not Found`: Survey does not exist or is not published.
- `403 Forbidden`: Survey is closed or user has already submitted.

---

### 2. POST Submit Survey Response
Submits the user's answers to the survey.

**Endpoint:** `POST /surveys/{slug}/respond`

**Parameters:**
- `slug` (URL Parameter): The unique slug of the survey.

**Headers:**
- `Content-Type: application/json` (or `multipart/form-data` if uploading files directly)
- `Accept: application/json`
- `Authorization: Bearer {token}` (Optional)

**Body (JSON Example):**
```json
{
    "answers": {
        "10": "John Doe",           // Question ID: Answer (String)
        "11": "5",                  // Question ID: Answer (Value)
        "12": ["Option 1", "Option 2"] // Question ID: Answers (Array for checkboxes)
    },
    "metadata": {
        "source": "email_campaign"
    },
    "started_at": "2024-03-20T10:00:00" // Optional: To calculate duration
}
```

**Body (Multipart/Form-Data for Files):**
To upload a file directly as an answer:
- `answers[13]`: (File Object)

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Thank you for your response!",
    "redirect_url": "https://example.com/thank-you",
    "response_id": 150
}
```

**Error Responses:**
- `422 Unprocessable Entity`: Validation failed (e.g., missing required fields).
- `403 Forbidden`: User already submitted.

---

### 3. POST Upload File (Async)
Uploads a file for a specific question separately. useful for large files or previewing before submission.

**Endpoint:** `POST /surveys/{slug}/upload`

**Headers:**
- `Content-Type: multipart/form-data`
- `Accept: application/json`

**Body:**
- `file`: (File, Required) The file to upload (Max 5MB).
- `question_id`: (Integer, Required) The ID of the question this file belongs to.

**Response (200 OK):**
```json
{
    "success": true,
    "path": "survey-uploads/1/randomname.jpg", // Path relative to storage
    "url": "/storage/survey-uploads/1/randomname.jpg" // Public URL
}
```
