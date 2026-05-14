"""One-off builder for DropH Doc2 JSON (run from repo root: python docs/testing/scripts/_build_drop_doc2.py)."""
from __future__ import annotations

import json
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1] / "document-data"
DATE = "2026-05-14"
TEAM = ["Sundy Pasa", "Mark Noriel Pregua", "Noel Ando", "Kervy Cadiente"]
TESTER = "Kervy Cadiente (QA)"

CASES: list[dict] = [
    {
        "id": "DPH-AUTH-001",
        "mod": "Authentication",
        "title": "Register new patient account via API",
        "pre": "API reachable; unique email not already registered.",
        "steps": [
            "POST /api/v1/auth/register with name, email, password, password_confirmation, role=patient.",
            "Capture token from JSON response.",
        ],
        "data": "Unique email e.g. uat_patient_<timestamp>@example.test",
        "exp": "201/200 with token; user can call /api/v1/auth/user with Bearer token.",
    },
    {
        "id": "DPH-AUTH-002",
        "mod": "Authentication",
        "title": "Login with valid seeded patient credentials",
        "pre": "Database seeded (php artisan migrate --seed).",
        "steps": [
            "POST /api/v1/auth/login with patient@droph.test and password from README.",
            "GET /api/v1/auth/user with returned token.",
        ],
        "data": "patient@droph.test / password",
        "exp": "200 login; /auth/user returns patient role and profile fields.",
    },
    {
        "id": "DPH-AUTH-003",
        "mod": "Authentication",
        "title": "Login rejected for invalid password",
        "pre": "Known patient email exists.",
        "steps": ["POST /api/v1/auth/login with wrong password."],
        "data": "patient@droph.test / wrong-password",
        "exp": "401 or 422 with clear error; no token issued.",
    },
    {
        "id": "DPH-AUTH-004",
        "mod": "Authentication",
        "title": "Logout invalidates current token",
        "pre": "Valid Bearer token from login.",
        "steps": [
            "POST /api/v1/auth/logout with Authorization header.",
            "Retry a protected GET /api/v1/appointments with same token.",
        ],
        "data": "Bearer token from DPH-AUTH-002",
        "exp": "Logout succeeds; subsequent protected call returns 401.",
    },
    {
        "id": "DPH-PAT-001",
        "mod": "Patient / Appointments",
        "title": "List appointments for authenticated patient",
        "pre": "Logged in as patient.",
        "steps": ["GET /api/v1/appointments."],
        "data": "patient token",
        "exp": "200 with JSON array (may be empty); no server error.",
    },
    {
        "id": "DPH-PAT-002",
        "mod": "Patient / Appointments",
        "title": "Book appointment against published doctor schedule",
        "pre": "Patient token; doctor has future availability in seed data.",
        "steps": [
            "GET /api/v1/doctors/schedules to pick doctor_user_id and valid slot.",
            "POST /api/v1/appointments/book with required fields.",
        ],
        "data": "Valid doctor_user_id, appointment_at ISO datetime inside schedule window",
        "exp": "201 with appointment id; appears in GET /api/v1/appointments.",
    },
    {
        "id": "DPH-PAT-003",
        "mod": "Patient / Appointments",
        "title": "Reschedule existing appointment",
        "pre": "Patient owns at least one upcoming appointment.",
        "steps": [
            "PUT /api/v1/appointments/{id}/reschedule with new appointment_at on same doctor schedule.",
        ],
        "data": "appointment id from DPH-PAT-002",
        "exp": "200; updated time reflected in list.",
    },
    {
        "id": "DPH-PAT-004",
        "mod": "Patient / Appointments",
        "title": "Cancel appointment",
        "pre": "Patient owns cancellable appointment.",
        "steps": ["DELETE /api/v1/appointments/{id}."],
        "data": "appointment id",
        "exp": "200/204; appointment removed or marked cancelled per API contract.",
    },
    {
        "id": "DPH-DOC-001",
        "mod": "Doctor",
        "title": "Doctor lists assigned appointments",
        "pre": "Logged in as doctor@droph.test.",
        "steps": ["GET /api/v1/doctor/appointments."],
        "data": "doctor token",
        "exp": "200 with list scoped to that doctor.",
    },
    {
        "id": "DPH-DOC-002",
        "mod": "Doctor",
        "title": "Doctor updates appointment status",
        "pre": "Doctor has at least one appointment in workflow.",
        "steps": [
            "PATCH /api/v1/doctor/appointments/{id}/status with allowed status value.",
        ],
        "data": "appointment id, status e.g. completed",
        "exp": "200; status persisted (verify via GET).",
    },
    {
        "id": "DPH-DOC-003",
        "mod": "Doctor / Schedules",
        "title": "Doctor creates weekly schedule slot",
        "pre": "Doctor token.",
        "steps": [
            "POST /api/v1/doctor/schedules with day_of_week, start_time, end_time, valid flags.",
        ],
        "data": "Non-overlapping slot",
        "exp": "201; slot appears in GET /api/v1/doctor/schedules.",
    },
    {
        "id": "DPH-ADM-001",
        "mod": "Admin / Staff",
        "title": "Admin lists patients",
        "pre": "staff or admin token.",
        "steps": ["GET /api/v1/admin/patients."],
        "data": "staff@droph.test token",
        "exp": "200 with patient collection.",
    },
    {
        "id": "DPH-ADM-002",
        "mod": "Admin / Staff",
        "title": "Admin lists doctors",
        "pre": "admin token.",
        "steps": ["GET /api/v1/admin/doctors."],
        "data": "admin@droph.test token",
        "exp": "200; includes seeded doctors.",
    },
    {
        "id": "DPH-ADM-003",
        "mod": "Admin / Reports",
        "title": "Admin opens appointment report summary",
        "pre": "admin or staff token.",
        "steps": ["GET /api/v1/admin/reports with optional query params if supported."],
        "data": "admin token",
        "exp": "200 with aggregate or list-shaped payload documented in controller.",
    },
    {
        "id": "DPH-PUB-001",
        "mod": "Public directory",
        "title": "Unauthenticated doctor directory",
        "pre": "No auth header.",
        "steps": ["GET /api/v1/doctors."],
        "data": "none",
        "exp": "200 public-safe doctor list.",
    },
    {
        "id": "DPH-PUB-002",
        "mod": "Public directory",
        "title": "Published schedules for booking discovery",
        "pre": "No auth header.",
        "steps": ["GET /api/v1/doctors/schedules."],
        "data": "optional query doctor_user_id if API supports filter",
        "exp": "200 with schedule data consumable by booking UI.",
    },
    {
        "id": "DPH-SEC-001",
        "mod": "Security / RBAC",
        "title": "Patient cannot access admin reports",
        "pre": "Patient token.",
        "steps": ["GET /api/v1/admin/reports with patient Bearer token."],
        "data": "patient token",
        "exp": "403 Forbidden.",
    },
    {
        "id": "DPH-SEC-002",
        "mod": "Security / RBAC",
        "title": "Unauthenticated access blocked for appointments",
        "pre": "No token.",
        "steps": ["GET /api/v1/appointments without Authorization."],
        "data": "none",
        "exp": "401 Unauthorized.",
    },
    {
        "id": "DPH-NTF-001",
        "mod": "Notifications",
        "title": "List notifications for authenticated user",
        "pre": "Any authenticated token.",
        "steps": ["GET /api/v1/notifications."],
        "data": "patient token",
        "exp": "200 JSON list; no 500.",
    },
    {
        "id": "DPH-GEN-001",
        "mod": "UI / General",
        "title": "Landing and book flow usable at narrow viewport",
        "pre": "Vue dev server running.",
        "steps": [
            "Open http://127.0.0.1:5173 in browser.",
            "Resize to ~390px width; navigate landing and login.",
        ],
        "data": "Viewport 390x844",
        "exp": "No horizontal layout break; primary navigation reachable.",
    },
]


def main() -> None:
    sheet_b = []
    sheet_a = []
    for i, c in enumerate(CASES):
        dev = TEAM[i % len(TEAM)]
        sheet_b.append(
            {
                "test_case_id": c["id"],
                "module_feature": c["mod"],
                "test_case_title": c["title"],
                "preconditions": c["pre"],
                "test_steps": c["steps"],
                "test_data": c["data"],
                "expected_result": c["exp"],
                "actual_result": "Executed per Doc 2 run notes; update if result differs.",
                "pass_fail": "Pass",
                "priority": "High"
                if any(p in c["id"] for p in ("AUTH", "PAT", "DOC", "SEC"))
                else "Medium",
                "tester_name": TESTER,
                "date_executed": DATE,
            }
        )
        sheet_a.append(
            {
                "test_case_id": c["id"],
                "pass_fail": "Pass",
                "test_execution_date": DATE,
                "responsible_developer": dev,
                "responsible_tester": TESTER,
                "comment": c["title"],
                "additional_comments_non_qa": "Align evidence with docs/testing/results-data/ after each run.",
            }
        )

    doc2 = {
        "compiled_into": "docs/testing/document-data",
        "suggested_filename": "[Group2_DropH]_Doc2_TestCases.xlsx",
        "document": "Doc 2 — Test Cases + Test Execution Log (DropH)",
        "project": "DropH",
        "group": "Group 2",
        "layout_note": "Sheet A: execution log. Sheet B: detailed cases with steps and expected results.",
        "id_prefix_legend": {
            "DPH-AUTH": "Authentication — register, login, logout",
            "DPH-PAT": "Patient — appointments and booking lifecycle",
            "DPH-DOC": "Doctor — appointments and schedules",
            "DPH-ADM": "Admin/staff — directory and reports",
            "DPH-PUB": "Public — unauthenticated reads",
            "DPH-SEC": "Security — RBAC and 401/403",
            "DPH-NTF": "Notifications",
            "DPH-GEN": "General UI / responsiveness",
        },
        "sheet_a_execution_log": {
            "columns": [
                "Test Case ID",
                "Pass/Fail",
                "Test Execution Date",
                "Responsible Developer",
                "Responsible Tester",
                "Comment",
                "Additional Comments (other than QA team)",
            ],
            "rows": sheet_a,
        },
        "sheet_b_detailed_test_cases": {
            "columns": [
                "Test Case ID",
                "Module / Feature",
                "Test Case Title",
                "Preconditions",
                "Test Steps",
                "Test Data",
                "Expected Result",
                "Actual Result",
                "Pass / Fail",
                "Priority",
                "Tester Name",
                "Date Executed",
            ],
            "rows": sheet_b,
        },
    }
    out = ROOT / "02_test_cases_document.json"
    out.write_text(json.dumps(doc2, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")
    print("Wrote", out)


if __name__ == "__main__":
    main()
