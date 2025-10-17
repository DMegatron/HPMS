# Hostel Pass Management System (HPMS) - Copilot Instructions

## Project Overview
A Laravel-based web application for managing hostel gate passes and leave passes for students at Adamas University.

## Week Definition
- **Week starts:** Monday
- **Week ends:** Sunday
- **Weekdays:** Monday to Friday
- **Weekends:** Saturday and Sunday

## Pass Rules and Permissions

### Gate Pass Rules (Short-term exit)

#### Weekend Pass (Saturday & Sunday)
1. **Up to 4 hours:** Warden approval only
2. **More than 4 hours:** Parent/Guardian approval required

#### Weekday Pass (Monday to Friday)
- **Any duration:** Parent/Guardian approval required

### Leave Pass Rules (Extended leave)
- **Any duration, any day:** Parent/Guardian approval required

## Database Schema

### Users Table (UUID Primary Key)
- `id` (UUID) - Primary key
- `name` (string)
- `email` (string, unique)
- `password` (hashed)
- `role` (enum: 'user', 'admin') - Default: 'user'
- `is_admin` (boolean) - Default: false
- `student_id` (string, nullable)
- `year` (integer, nullable)
- `course` (string, nullable)
- `department` (string, nullable)
- `hostel_name` (string, nullable)
- `hostel_room_no` (string, nullable)
- `guardian_name` (string, nullable)
- `guardian_relation` (string, nullable)
- `guardian_contact_no` (string, nullable)

### Gate Passes Table
- `id` (auto-increment)
- `user_id` (UUID, foreign key)
- `purpose` (text)
- `from_datetime` (datetime)
- `to_datetime` (datetime)
- `pass_type` (enum: 'standard', 'special')
  - 'standard': Warden-only approval (weekends ≤4 hours)
  - 'special': Guardian + Warden approval (weekends >4 hours or weekdays)
- `status` (enum: 'pending', 'approved', 'rejected', 'expired')
- `guardian_contact` (text, nullable)
- `guardian_approved` (boolean)
- `warden_approved` (boolean)
- `warden_remarks` (text, nullable)
- `guardian_remarks` (text, nullable)
- `qr_code` (string, nullable)
- `actual_exit_time` (datetime, nullable)
- `actual_entry_time` (datetime, nullable)
- `is_overdue` (boolean)

### Leave Passes Table
- `id` (auto-increment)
- `user_id` (UUID, foreign key)
- `purpose` (text)
- `from_date` (date)
- `to_date` (date)
- `destination` (text)
- `guardian_contact` (text)
- `status` (enum: 'pending', 'approved', 'rejected', 'expired')
- `coordinator_approved` (boolean)
- `warden_approved` (boolean)
- `guardian_approved` (boolean)

## Business Logic

### Pass Type Determination
```php
// When creating a gate pass:
$dayOfWeek = Carbon::parse($from_datetime)->dayOfWeek;
$isWeekend = in_array($dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY]);
$duration = Carbon::parse($from_datetime)->diffInHours(Carbon::parse($to_datetime));

if ($isWeekend && $duration <= 4) {
    $pass_type = 'standard'; // Warden approval only
} else {
    $pass_type = 'special'; // Guardian + Warden approval required
}
```

### Validation Rules
- No overlapping gate passes
- Guardian approval required for special passes
- All leave passes require guardian approval
- Students can have multiple gate passes if previous ones are completed

## Admin Management
- Admins are created via CLI only: `php artisan admin:create`
- Admin emails: admin@adamasuniversity.ac.in
- No web-based admin registration

## Key Features
1. **Student Registration:** Web-based with all student details
2. **Gate Pass Application:** Automatic pass type determination
3. **Leave Pass Application:** Multi-day absence requests
4. **Admin Dashboard:** Approve/reject pass applications
5. **User Dashboard:** Track pass status and statistics
6. **QR Code Generation:** For approved passes (to be implemented)

## Tech Stack
- Laravel 12.x
- MySQL Database
- Tailwind CSS
- Alpine.js
- Blade Templates

## Important Conventions
- Always use UUID for user_id foreign keys
- Week starts Monday (use Carbon::MONDAY through Carbon::SUNDAY)
- Pass type auto-determination based on day and duration
- All dates use Carbon for manipulation
- Status badges: yellow (pending), green (approved), red (rejected)

## Code Style
- Use descriptive variable names
- Follow Laravel conventions
- Add comments for business logic
- Use proper validation rules
- Handle edge cases (overlapping passes, expired passes)

## Security
- Admins managed via CLI only
- Role-based access control (admin vs user)
- Password hashing
- CSRF protection on all forms
- Email verification for users
