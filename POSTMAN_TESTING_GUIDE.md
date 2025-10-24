# HPMS Scanner API - Postman Testing Guide

## Updated API for JSON QR Codes

Your QR codes contain JSON data, so all endpoints now accept `qr_data` (JSON string) instead of simple `qr_code`.

---

## 1. Verify Pass (POST)

**URL:** 
```
http://localhost:8000/api/pass/verify
```

**Method:** POST

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (raw JSON) - Gate Pass:**
```json
{
  "qr_data": "{\"type\":\"gate_pass\",\"id\":9,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_datetime\":\"2025-10-20T11:00:00+00:00\",\"to_datetime\":\"2025-10-20T15:00:00+00:00\",\"pass_type\":\"special\",\"qr_code\":\"GP-9-Kf8P10cg7HK6nGE6\",\"generated_at\":\"2025-10-19T14:42:15+00:00\"}"
}
```

**Body (raw JSON) - Leave Pass:**
```json
{
  "qr_data": "{\"type\":\"leave_pass\",\"id\":8,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_date\":\"2025-11-11\",\"to_date\":\"2026-01-01\",\"qr_code\":\"LP-8-cUZpahwohE\",\"generated_at\":\"2025-10-19T14:42:48+00:00\"}"
}
```

---

## 2. Scan Gate Pass Exit (POST)

**URL:**
```
http://localhost:8000/api/scan/gatepass/exit
```

**Method:** POST

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (raw JSON):**
```json
{
  "qr_data": "{\"type\":\"gate_pass\",\"id\":9,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_datetime\":\"2025-10-20T11:00:00+00:00\",\"to_datetime\":\"2025-10-20T15:00:00+00:00\",\"pass_type\":\"special\",\"qr_code\":\"GP-9-Kf8P10cg7HK6nGE6\",\"generated_at\":\"2025-10-19T14:42:15+00:00\"}"
}
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Exit recorded successfully",
  "data": {
    "pass_id": 9,
    "pass_type": "gate",
    "student_name": "Soujatya Bhunia",
    "student_id": "UG/02/BTCSE/2022/102",
    "hostel_name": "Your Hostel",
    "hostel_room": "Your Room",
    "purpose": "...",
    "from_datetime": "2025-10-20 11:00:00",
    "to_datetime": "2025-10-20 15:00:00",
    "exit_time": "2025-10-19 20:15:30",
    "scanned_at": "2025-10-19 20:15:30"
  }
}
```

---

## 3. Scan Gate Pass Entry (POST)

**URL:**
```
http://localhost:8000/api/scan/gatepass/entry
```

**Method:** POST

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (raw JSON):**
```json
{
  "qr_data": "{\"type\":\"gate_pass\",\"id\":9,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_datetime\":\"2025-10-20T11:00:00+00:00\",\"to_datetime\":\"2025-10-20T15:00:00+00:00\",\"pass_type\":\"special\",\"qr_code\":\"GP-9-Kf8P10cg7HK6nGE6\",\"generated_at\":\"2025-10-19T14:42:15+00:00\"}"
}
```

---

## 4. Scan Leave Pass Exit (POST)

**URL:**
```
http://localhost:8000/api/scan/leavepass/exit
```

**Method:** POST

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (raw JSON):**
```json
{
  "qr_data": "{\"type\":\"leave_pass\",\"id\":8,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_date\":\"2025-11-11\",\"to_date\":\"2026-01-01\",\"qr_code\":\"LP-8-cUZpahwohE\",\"generated_at\":\"2025-10-19T14:42:48+00:00\"}"
}
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Exit recorded successfully",
  "data": {
    "pass_id": 8,
    "pass_type": "leave",
    "student_name": "Soujatya Bhunia",
    "student_id": "UG/02/BTCSE/2022/102",
    "hostel_name": "Your Hostel",
    "hostel_room": "Your Room",
    "purpose": "...",
    "destination": "...",
    "from_date": "2025-11-11",
    "to_date": "2026-01-01",
    "exit_time": "2025-10-19 20:20:45",
    "scanned_at": "2025-10-19 20:20:45"
  }
}
```

---

## 5. Scan Leave Pass Entry (POST)

**URL:**
```
http://localhost:8000/api/scan/leavepass/entry
```

**Method:** POST

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body (raw JSON):**
```json
{
  "qr_data": "{\"type\":\"leave_pass\",\"id\":8,\"user_id\":\"27501a1e-5fd4-475b-a7d6-b4570da11a53\",\"user_name\":\"Soujatya Bhunia\",\"student_id\":\"UG/02/BTCSE/2022/102\",\"from_date\":\"2025-11-11\",\"to_date\":\"2026-01-01\",\"qr_code\":\"LP-8-cUZpahwohE\",\"generated_at\":\"2025-10-19T14:42:48+00:00\"}"
}
```

---

## Quick Setup in Postman

### Step 1: Create New Request
1. Open Postman
2. Click **New** → **HTTP Request**
3. Select **POST** method

### Step 2: Set URL
For Gate Pass Exit:
```
http://localhost:8000/api/scan/gatepass/exit
```

### Step 3: Add Headers
Click **Headers** tab and add:
- Key: `Content-Type` | Value: `application/json`
- Key: `Accept` | Value: `application/json`

### Step 4: Add Body
1. Click **Body** tab
2. Select **raw**
3. Select **JSON** from dropdown
4. Paste the JSON with `qr_data`

### Step 5: Send Request
Click **Send** button

---

## Testing Flow

### Complete Gate Pass Flow:
1. **Verify Pass** → Check if pass is valid
2. **Scan Exit** → Record when student leaves
3. **Scan Entry** → Record when student returns

### Complete Leave Pass Flow:
1. **Verify Pass** → Check if pass is valid
2. **Scan Exit** → Record when student leaves
3. **Scan Entry** → Record when student returns

---

## Error Responses

### Invalid QR Format:
```json
{
  "success": false,
  "message": "Invalid gate pass QR code"
}
```

### Pass Not Found:
```json
{
  "success": false,
  "message": "Gate pass not found"
}
```

### Already Scanned:
```json
{
  "success": false,
  "message": "Student has already exited",
  "exit_time": "2025-10-19 20:15:30"
}
```

### Not Approved:
```json
{
  "success": false,
  "message": "Gate pass is not approved",
  "status": "pending"
}
```

---

## Import Postman Collection

Save this as `HPMS_Scanner_API.postman_collection.json`:

```json
{
  "info": {
    "name": "HPMS Scanner API (JSON QR)",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Verify Pass",
      "request": {
        "method": "POST",
        "header": [
          {"key": "Content-Type", "value": "application/json"},
          {"key": "Accept", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"qr_data\":\"{\\\"type\\\":\\\"gate_pass\\\",\\\"id\\\":9,\\\"user_id\\\":\\\"27501a1e-5fd4-475b-a7d6-b4570da11a53\\\",\\\"user_name\\\":\\\"Soujatya Bhunia\\\",\\\"student_id\\\":\\\"UG/02/BTCSE/2022/102\\\",\\\"from_datetime\\\":\\\"2025-10-20T11:00:00+00:00\\\",\\\"to_datetime\\\":\\\"2025-10-20T15:00:00+00:00\\\",\\\"pass_type\\\":\\\"special\\\",\\\"qr_code\\\":\\\"GP-9-Kf8P10cg7HK6nGE6\\\",\\\"generated_at\\\":\\\"2025-10-19T14:42:15+00:00\\\"}\"}"
        },
        "url": "http://localhost:8000/api/pass/verify"
      }
    },
    {
      "name": "Scan Gate Pass Exit",
      "request": {
        "method": "POST",
        "header": [
          {"key": "Content-Type", "value": "application/json"},
          {"key": "Accept", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"qr_data\":\"{\\\"type\\\":\\\"gate_pass\\\",\\\"id\\\":9,\\\"user_id\\\":\\\"27501a1e-5fd4-475b-a7d6-b4570da11a53\\\",\\\"user_name\\\":\\\"Soujatya Bhunia\\\",\\\"student_id\\\":\\\"UG/02/BTCSE/2022/102\\\",\\\"from_datetime\\\":\\\"2025-10-20T11:00:00+00:00\\\",\\\"to_datetime\\\":\\\"2025-10-20T15:00:00+00:00\\\",\\\"pass_type\\\":\\\"special\\\",\\\"qr_code\\\":\\\"GP-9-Kf8P10cg7HK6nGE6\\\",\\\"generated_at\\\":\\\"2025-10-19T14:42:15+00:00\\\"}\"}"
        },
        "url": "http://localhost:8000/api/scan/gatepass/exit"
      }
    },
    {
      "name": "Scan Gate Pass Entry",
      "request": {
        "method": "POST",
        "header": [
          {"key": "Content-Type", "value": "application/json"},
          {"key": "Accept", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"qr_data\":\"{\\\"type\\\":\\\"gate_pass\\\",\\\"id\\\":9,\\\"user_id\\\":\\\"27501a1e-5fd4-475b-a7d6-b4570da11a53\\\",\\\"user_name\\\":\\\"Soujatya Bhunia\\\",\\\"student_id\\\":\\\"UG/02/BTCSE/2022/102\\\",\\\"from_datetime\\\":\\\"2025-10-20T11:00:00+00:00\\\",\\\"to_datetime\\\":\\\"2025-10-20T15:00:00+00:00\\\",\\\"pass_type\\\":\\\"special\\\",\\\"qr_code\\\":\\\"GP-9-Kf8P10cg7HK6nGE6\\\",\\\"generated_at\\\":\\\"2025-10-19T14:42:15+00:00\\\"}\"}"
        },
        "url": "http://localhost:8000/api/scan/gatepass/entry"
      }
    },
    {
      "name": "Scan Leave Pass Exit",
      "request": {
        "method": "POST",
        "header": [
          {"key": "Content-Type", "value": "application/json"},
          {"key": "Accept", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"qr_data\":\"{\\\"type\\\":\\\"leave_pass\\\",\\\"id\\\":8,\\\"user_id\\\":\\\"27501a1e-5fd4-475b-a7d6-b4570da11a53\\\",\\\"user_name\\\":\\\"Soujatya Bhunia\\\",\\\"student_id\\\":\\\"UG/02/BTCSE/2022/102\\\",\\\"from_date\\\":\\\"2025-11-11\\\",\\\"to_date\\\":\\\"2026-01-01\\\",\\\"qr_code\\\":\\\"LP-8-cUZpahwohE\\\",\\\"generated_at\\\":\\\"2025-10-19T14:42:48+00:00\\\"}\"}"
        },
        "url": "http://localhost:8000/api/scan/leavepass/exit"
      }
    },
    {
      "name": "Scan Leave Pass Entry",
      "request": {
        "method": "POST",
        "header": [
          {"key": "Content-Type", "value": "application/json"},
          {"key": "Accept", "value": "application/json"}
        ],
        "body": {
          "mode": "raw",
          "raw": "{\"qr_data\":\"{\\\"type\\\":\\\"leave_pass\\\",\\\"id\\\":8,\\\"user_id\\\":\\\"27501a1e-5fd4-475b-a7d6-b4570da11a53\\\",\\\"user_name\\\":\\\"Soujatya Bhunia\\\",\\\"student_id\\\":\\\"UG/02/BTCSE/2022/102\\\",\\\"from_date\\\":\\\"2025-11-11\\\",\\\"to_date\\\":\\\"2026-01-01\\\",\\\"qr_code\\\":\\\"LP-8-cUZpahwohE\\\",\\\"generated_at\\\":\\\"2025-10-19T14:42:48+00:00\\\"}\"}"
        },
        "url": "http://localhost:8000/api/scan/leavepass/entry"
      }
    }
  ]
}
```

Import via **Postman** → **Import** → Select file → Done!
