# HPMS API Documentation for Android Scanner App

## Base URL
```
http://your-domain.com/api
```

## API Endpoints

### 1. Verify Pass by QR Code
**GET** `/pass/verify/{qr_code}`

**Description:** Verify if a QR code is valid and get pass details before scanning.

**Response Example:**
```json
{
  "success": true,
  "message": "Pass found",
  "data": {
    "pass_id": 1,
    "pass_type": "gate",
    "qr_code": "GP-12345-ABCDE",
    "status": "approved",
    "is_expired": false,
    "is_valid": true,
    "student": {
      "name": "John Doe",
      "student_id": "ADM001234",
      "email": "john@example.com",
      "year": 2,
      "course": "B.Tech",
      "department": "Computer Science",
      "hostel_name": "Hostel A",
      "hostel_room": "101"
    },
    "purpose": "Medical appointment",
    "from_datetime": "2025-10-19 14:00:00",
    "to_datetime": "2025-10-19 18:00:00",
    "actual_exit_time": null,
    "actual_entry_time": null,
    "is_overdue": false
  }
}
```

---

### 2. Scan Gate Pass - Exit
**POST** `/scan/gatepass/exit`

**Description:** Record student exit time when scanning gate pass at exit gate.

**Request Body:**
```json
{
  "qr_code": "GP-12345-ABCDE"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Exit recorded successfully",
  "data": {
    "pass_id": 1,
    "pass_type": "gate",
    "student_name": "John Doe",
    "student_id": "ADM001234",
    "hostel_name": "Hostel A",
    "hostel_room": "101",
    "purpose": "Medical appointment",
    "from_datetime": "2025-10-19 14:00:00",
    "to_datetime": "2025-10-19 18:00:00",
    "exit_time": "2025-10-19 14:05:23",
    "scanned_at": "2025-10-19 14:05:23"
  }
}
```

**Error Responses:**
- **404:** Gate pass not found
- **403:** Gate pass not approved or expired
- **400:** Student already exited

---

### 3. Scan Gate Pass - Entry
**POST** `/scan/gatepass/entry`

**Description:** Record student entry time when scanning gate pass at entry gate.

**Request Body:**
```json
{
  "qr_code": "GP-12345-ABCDE"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Entry recorded successfully",
  "data": {
    "pass_id": 1,
    "pass_type": "gate",
    "student_name": "John Doe",
    "student_id": "ADM001234",
    "hostel_name": "Hostel A",
    "hostel_room": "101",
    "purpose": "Medical appointment",
    "from_datetime": "2025-10-19 14:00:00",
    "to_datetime": "2025-10-19 18:00:00",
    "exit_time": "2025-10-19 14:05:23",
    "entry_time": "2025-10-19 17:45:12",
    "is_overdue": false,
    "scanned_at": "2025-10-19 17:45:12"
  }
}
```

**Error Responses:**
- **404:** Gate pass not found
- **403:** Gate pass not approved
- **400:** Student has not exited yet or already entered

---

### 4. Scan Leave Pass - Exit
**POST** `/scan/leavepass/exit`

**Description:** Record student exit time when scanning leave pass at exit gate.

**Request Body:**
```json
{
  "qr_code": "LP-12345-ABCDE"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Exit recorded successfully",
  "data": {
    "pass_id": 1,
    "pass_type": "leave",
    "student_name": "John Doe",
    "student_id": "ADM001234",
    "hostel_name": "Hostel A",
    "hostel_room": "101",
    "purpose": "Family function",
    "destination": "Mumbai",
    "from_date": "2025-10-20",
    "to_date": "2025-10-25",
    "exit_time": "2025-10-20 08:15:00",
    "scanned_at": "2025-10-20 08:15:00"
  }
}
```

---

### 5. Scan Leave Pass - Entry
**POST** `/scan/leavepass/entry`

**Description:** Record student entry time when scanning leave pass at entry gate.

**Request Body:**
```json
{
  "qr_code": "LP-12345-ABCDE"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Entry recorded successfully",
  "data": {
    "pass_id": 1,
    "pass_type": "leave",
    "student_name": "John Doe",
    "student_id": "ADM001234",
    "hostel_name": "Hostel A",
    "hostel_room": "101",
    "purpose": "Family function",
    "destination": "Mumbai",
    "from_date": "2025-10-20",
    "to_date": "2025-10-25",
    "exit_time": "2025-10-20 08:15:00",
    "entry_time": "2025-10-25 20:30:00",
    "is_overdue": false,
    "scanned_at": "2025-10-25 20:30:00"
  }
}
```

---

## Common Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "qr_code": ["The qr code field is required."]
  }
}
```

### Not Found (404)
```json
{
  "success": false,
  "message": "Gate pass not found"
}
```

### Forbidden (403)
```json
{
  "success": false,
  "message": "Gate pass is not approved",
  "status": "pending"
}
```

### Bad Request (400)
```json
{
  "success": false,
  "message": "Student has already exited",
  "exit_time": "2025-10-19 14:05:23"
}
```

---

## Testing the API

### Using cURL (Exit)
```bash
curl -X POST http://your-domain.com/api/scan/gatepass/exit \
  -H "Content-Type: application/json" \
  -d '{"qr_code": "GP-12345-ABCDE"}'
```

### Using cURL (Entry)
```bash
curl -X POST http://your-domain.com/api/scan/gatepass/entry \
  -H "Content-Type: application/json" \
  -d '{"qr_code": "GP-12345-ABCDE"}'
```

### Using cURL (Verify)
```bash
curl -X GET http://your-domain.com/api/pass/verify/GP-12345-ABCDE
```

---

## Android Integration Notes

1. **QR Code Scanning:** Use ZXing or ML Kit for QR scanning
2. **HTTP Requests:** Use Retrofit or Volley for API calls
3. **Error Handling:** Implement proper error messages for all status codes
4. **Offline Mode:** Consider caching and sync mechanism for offline scanning
5. **Authentication:** Currently no auth required, can add API tokens if needed

---

## Flow Diagram

### Gate Pass Flow
```
1. Scan QR at Exit Gate → POST /scan/gatepass/exit → Record exit_time
2. Scan QR at Entry Gate → POST /scan/gatepass/entry → Record entry_time
```

### Leave Pass Flow
```
1. Scan QR at Exit Gate → POST /scan/leavepass/exit → Record exit_time
2. Scan QR at Entry Gate → POST /scan/leavepass/entry → Record entry_time
```

---

## Status Codes Summary
- `200` - Success
- `400` - Bad Request (duplicate scan, invalid state)
- `403` - Forbidden (not approved, expired)
- `404` - Not Found (invalid QR code)
- `422` - Validation Error
