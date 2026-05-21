# TODO - Fix “Attendance not connected” in laravel_crud

## Step 1
- [ ] Fix broken attendance migration (`database/migrations/2026_04_23_020829_create_attendance_table.php`) to create the full `attendance` schema (gym_member_id, check_in/out date+time, duration_hours, activity_type, notes, timestamps, FK).

## Step 2
- [ ] Fix `Attendance` model casts (`app/Models/Attendance.php`) so TIME fields are cast correctly (no datetime casts for TIME columns).

## Step 3
- [ ] Fix `ClientController@checkOut` duration calculation (`app/Http/Controllers/ClientController.php`) to compute duration using date+time (not assuming datetime object in `check_in_time`).

## Step 4
- [ ] Run migrations (`php artisan migrate:fresh`) and verify attendance check-in/out works in client UI.
