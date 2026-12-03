# Workshop 3 – Postman Testing Guide (Students & Courses API)

This guide tests the REST API for the Training Institute Management System.

## 1. Start the application

```bash
cd ~/6CS056/AdvanceFullStack
php artisan serve
```

The API base URL is `http://localhost:8000`. All endpoints are under `/api`.

## 2. Import the collection

1. Open Postman.
2. Click **Import** and select `postman/Workshop3_API.postman_collection.json`.
3. Check the collection variables:
   - `baseUrl` = `http://localhost:8000`
   - `studentId` = `1` (the "POST create student" request updates this automatically)
   - `courseId` = `1` (the "POST create course" request updates this automatically)

## 3. Headers used

Every request should send:

| Header | Value |
| --- | --- |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` (POST / PUT only) |

Sending `Accept: application/json` is important so validation errors come back as JSON (422) and missing records as JSON (404).

## 4. Student endpoints

| Method | URL | Success | Body required |
| --- | --- | --- | --- |
| GET | `/api/students` | 200 | No |
| POST | `/api/students` | 201 | Yes |
| GET | `/api/students/{student}` | 200 | No |
| PUT/PATCH | `/api/students/{student}` | 200 | Yes |
| DELETE | `/api/students/{student}` | 204 | No |

**POST / PUT sample body**

```json
{
  "name": "Jane Doe",
  "email": "jane.doe@example.com",
  "phone": "+234 800 000 0000",
  "address": "12 Olive Street, Lagos",
  "date_of_birth": "2000-05-14"
}
```

**Expected 201 response shape**

```json
{
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane.doe@example.com",
    "phone": "+234 800 000 0000",
    "address": "12 Olive Street, Lagos",
    "date_of_birth": "2000-05-14",
    "age": 26,
    "created_at": "...",
    "updated_at": "..."
  }
}
```

**Expected 204 response:** empty body.

## 5. Course endpoints

| Method | URL | Success | Body required |
| --- | --- | --- | --- |
| GET | `/api/courses` | 200 | No |
| POST | `/api/courses` | 201 | Yes |
| GET | `/api/courses/{course}` | 200 | No |
| PUT/PATCH | `/api/courses/{course}` | 200 | Yes |
| DELETE | `/api/courses/{course}` | 204 | No |

**POST / PUT sample body**

```json
{
  "name": "Advanced Web Development",
  "description": "A practical full stack course.",
  "duration": 12,
  "fee": 250.00,
  "difficulty": "Medium",
  "is_active": true
}
```

**Expected 201 response shape**

```json
{
  "data": {
    "id": 1,
    "name": "Advanced Web Development",
    "description": "A practical full stack course.",
    "duration": 12,
    "fee": 250,
    "difficulty": "Medium",
    "is_active": true,
    "created_at": "...",
    "updated_at": "..."
  }
}
```

## 6. Validation failure tests (422)

**Invalid student** – `POST /api/students`

```json
{
  "name": "",
  "email": "not-an-email",
  "phone": ""
}
```

Expected: `422 Unprocessable Content` with an `errors` object containing `name`, `email`, `phone`.

**Duplicate student email** – `POST /api/students` using an email that already exists (for example `jane.doe@example.com` after creating the student). Expected: `422` with `errors.email`.

**Invalid course** – `POST /api/courses`

```json
{
  "name": "Bad Course",
  "duration": 0,
  "fee": -5,
  "difficulty": "Expert",
  "is_active": "not-a-boolean"
}
```

Expected: `422` with `errors` for `name`, `duration`, `fee`, `difficulty`, `is_active`.

## 7. 404 tests

| Method | URL | Expected |
| --- | --- | --- |
| GET | `/api/students/999999` | 404 |
| GET | `/api/courses/999999` | 404 |
| GET | `/api/students/{student}` after deleting it | 404 |

Route model binding returns 404 automatically when the record does not exist.

## 8. Status codes summary

| Code | Meaning |
| --- | --- |
| 200 | OK (list / show / update) |
| 201 | Created (store) |
| 204 | No Content (destroy) |
| 404 | Record not found |
| 422 | Validation failed |

## 9. Recommended test order

1. GET all students (empty `data` array is fine).
2. POST create student (captures `studentId`).
3. GET single student.
4. PUT update student.
5. GET single student again to confirm the update.
6. POST duplicate email (expect 422).
7. POST invalid student (expect 422).
8. DELETE student (expect 204).
9. GET the deleted student (expect 404).
10. Repeat the same sequence for courses, finishing with the invalid difficulty and 404 tests.

> Note: `PUT`/`PATCH` validation requires the full set of required fields (`name`, `email`, `phone` for students; `name`, `duration`, `fee`, `difficulty` for courses), so always send the complete body.
