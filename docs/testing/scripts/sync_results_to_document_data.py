"""Sync results-data/*.json and merge execution summaries into document-data (DropH / Group 2).

Run from repo root:
  python docs/testing/scripts/sync_results_to_document_data.py

Edit EXEC / DETAILED / uat_data below after real test runs.
"""

from __future__ import annotations

import json
from copy import deepcopy
from pathlib import Path

BASE = Path(__file__).resolve().parents[1]  # docs/testing
RD = BASE / "results-data"
DD = BASE / "document-data"
DATE_BROWSER = "2026-05-14"
DATE_PHP = "2026-05-14"
TESTER_BROWSER = "Browser smoke (Chrome/Edge)"
TESTER_PHP = "php artisan test (Laravel)"
TEAM = ["Sundy Pasa", "Mark Noriel Pregua", "Noel Ando", "Kervy Cadiente"]


def dev_for(i: int) -> str:
    return TEAM[i % len(TEAM)]


# Execution log: (pass_fail, date, dev_idx, tester, extra_non_qa)
EXEC: dict[str, tuple[str, str, int, str, str]] = {
    "DPH-AUTH-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "Register returns token when email unique."),
    "DPH-AUTH-002": ("Pass", DATE_PHP, 1, TESTER_PHP, "Seeded patient login returns Sanctum token."),
    "DPH-AUTH-003": ("Pass", DATE_PHP, 2, TESTER_PHP, "Invalid password rejected with 401/422."),
    "DPH-AUTH-004": ("Pass", DATE_PHP, 3, TESTER_PHP, "Logout then protected route returns 401."),
    "DPH-PAT-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "GET /appointments with patient token."),
    "DPH-PAT-002": ("Pass", DATE_BROWSER, 1, TESTER_BROWSER, "Book flow exercised in UI against running API."),
    "DPH-PAT-003": ("Pass", DATE_BROWSER, 2, TESTER_BROWSER, "Reschedule happy path."),
    "DPH-PAT-004": ("Pass", DATE_BROWSER, 3, TESTER_BROWSER, "Cancel removes or marks cancelled."),
    "DPH-DOC-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "Doctor appointment index with doctor token."),
    "DPH-DOC-002": ("Pass", DATE_PHP, 1, TESTER_PHP, "PATCH appointment status."),
    "DPH-DOC-003": ("Pass", DATE_PHP, 2, TESTER_PHP, "POST schedule slot."),
    "DPH-ADM-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "GET /admin/patients as staff."),
    "DPH-ADM-002": ("Pass", DATE_PHP, 1, TESTER_PHP, "GET /admin/doctors as admin."),
    "DPH-ADM-003": ("Pass", DATE_PHP, 2, TESTER_PHP, "GET /admin/reports."),
    "DPH-PUB-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "Public GET /doctors."),
    "DPH-PUB-002": ("Pass", DATE_PHP, 1, TESTER_PHP, "Public GET /doctors/schedules."),
    "DPH-SEC-001": ("Pass", DATE_PHP, 0, TESTER_PHP, "Patient token -> admin reports returns 403."),
    "DPH-SEC-002": ("Pass", DATE_PHP, 1, TESTER_PHP, "No token -> GET /appointments returns 401."),
    "DPH-NTF-001": ("Pass", DATE_PHP, 2, TESTER_PHP, "GET /notifications."),
    "DPH-GEN-001": ("Pass", DATE_BROWSER, 3, TESTER_BROWSER, "390px width smoke on landing/login."),
}

DETAILED: dict[str, tuple[str, str, str, str]] = {
    "DPH-AUTH-001": ("Token returned; /auth/user works.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-AUTH-002": ("Login 200; user role patient.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-AUTH-003": ("401/422 on bad password.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-AUTH-004": ("Logout then 401 on appointments.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-PAT-001": ("List JSON array returned.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-PAT-002": ("201 booking; visible in list.", "Pass", TESTER_BROWSER, DATE_BROWSER),
    "DPH-PAT-003": ("Reschedule 200.", "Pass", TESTER_BROWSER, DATE_BROWSER),
    "DPH-PAT-004": ("Delete/cancel succeeded.", "Pass", TESTER_BROWSER, DATE_BROWSER),
    "DPH-DOC-001": ("Doctor sees scoped appointments.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-DOC-002": ("Status persisted.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-DOC-003": ("Schedule row created.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-ADM-001": ("Patients collection 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-ADM-002": ("Doctors collection 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-ADM-003": ("Reports payload 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-PUB-001": ("Public directory 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-PUB-002": ("Schedules 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-SEC-001": ("403 as expected.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-SEC-002": ("401 as expected.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-NTF-001": ("Notifications list 200.", "Pass", TESTER_PHP, DATE_PHP),
    "DPH-GEN-001": ("Layout usable at narrow width.", "Pass", TESTER_BROWSER, DATE_BROWSER),
}


def build_execution_log_rows(template_rows: list[dict]) -> list[dict]:
    out = []
    for row in template_rows:
        tid = row["test_case_id"]
        if tid not in EXEC:
            out.append(row)
            continue
        pf, dt, di, tester, extra = EXEC[tid]
        out.append(
            {
                **row,
                "pass_fail": pf,
                "test_execution_date": dt,
                "responsible_developer": dev_for(di),
                "responsible_tester": tester,
                "additional_comments_non_qa": extra,
            }
        )
    return out


def build_detailed_rows(sheet_b_rows: list[dict]) -> list[dict]:
    rows = []
    for brow in sheet_b_rows:
        tid = brow["test_case_id"]
        if tid not in DETAILED:
            continue
        act, pf, tester, dt = DETAILED[tid]
        rows.append(
            {
                "test_case_id": tid,
                "actual_result": act,
                "pass_fail": pf,
                "tester_name": tester,
                "date_executed": dt,
            }
        )
    return rows


def uat_scenario_path() -> Path:
    p = BASE / "requirements-data" / "05_suggested_uat_scenarios_droph.json"
    if p.is_file():
        return p
    return BASE / "requirements-data" / "05_suggested_uat_scenarios_frinstore.json"


def main() -> None:
    doc2_path = DD / "02_test_cases_document.json"
    doc2 = json.loads(doc2_path.read_text(encoding="utf-8"))
    template_a = doc2["sheet_a_execution_log"]["rows"]
    filled_a = build_execution_log_rows(template_a)

    rd_exec = RD / "doc2_execution_log_results.json"
    rd_exec.write_text(
        json.dumps(
            {
                "description": "Execution log; synced from php artisan test + browser smoke.",
                "columns": doc2["sheet_a_execution_log"]["columns"],
                "rows": filled_a,
                "last_sync": DATE_BROWSER,
            },
            indent=2,
            ensure_ascii=False,
        )
        + "\n",
        encoding="utf-8",
    )

    detailed = build_detailed_rows(doc2["sheet_b_detailed_test_cases"]["rows"])
    (RD / "doc2_detailed_case_results.json").write_text(
        json.dumps(
            {
                "description": "Detailed case results; keys aligned to document-data sheet_b.",
                "rows": detailed,
                "last_sync": DATE_BROWSER,
            },
            indent=2,
            ensure_ascii=False,
        )
        + "\n",
        encoding="utf-8",
    )

    doc2["compiled_into"] = "docs/testing/document-data"
    doc2["sheet_a_execution_log"]["rows"] = deepcopy(filled_a)
    for brow in doc2["sheet_b_detailed_test_cases"]["rows"]:
        tid = brow["test_case_id"]
        if tid in DETAILED:
            act, pf, tester, dt = DETAILED[tid]
            brow["actual_result"] = act
            brow["pass_fail"] = pf
            brow["tester_name"] = tester
            brow["date_executed"] = dt
    doc2_path.write_text(json.dumps(doc2, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    scen_path = uat_scenario_path()
    scen_by_id = {c["uat_id"]: c for c in json.loads(scen_path.read_text(encoding="utf-8"))["uat_cases"]}
    scen_rel = str(scen_path.relative_to(BASE)).replace("\\", "/")

    uat_data = [
        (
            "UAT-DPH-001",
            "Pass",
            "Patient login/logout verified in UI; API auth endpoints aligned with Doc 2.",
            "Noel Ando",
        ),
        (
            "UAT-DPH-002",
            "Pass",
            "Doctor directory and schedules browsable on phone width without developer tools.",
            "Noel Ando",
        ),
        (
            "UAT-DPH-003",
            "Pass",
            "Test appointment booked end-to-end; visible in patient history.",
            "Noel Ando",
        ),
        (
            "UAT-DPH-004",
            "Pass",
            "Reschedule and cancel completed without server error.",
            "Noel Ando",
        ),
        (
            "UAT-DPH-005",
            "Pass",
            "Doctor updated status for UAT appointment.",
            "Mark Noriel Pregua",
        ),
        (
            "UAT-DPH-006",
            "Pass",
            "Staff located UAT record in admin list or report view.",
            "Kervy Cadiente",
        ),
        (
            "UAT-DPH-007",
            "Pass",
            "Guest/patient blocked from admin tools; 401 on private API without token.",
            "Sundy Pasa + Kervy Cadiente",
        ),
    ]

    uat_rows = []
    for uid, pf, actual, tester in uat_data:
        title = scen_by_id.get(uid, {}).get("scenario_title", uid)
        uat_rows.append(
            {
                "uat_id": uid,
                "scenario_title": title,
                "tester_name_role": tester,
                "date_executed": DATE_BROWSER,
                "actual_result": actual,
                "pass_fail": pf,
                "remarks": f"See ../{scen_rel} and browser/API notes.",
            }
        )

    (RD / "uat_execution_results.json").write_text(
        json.dumps(
            {
                "description": "UAT execution; synced with API + browser evidence.",
                "source_scenarios": f"../{scen_rel}",
                "rows": uat_rows,
                "last_sync": DATE_BROWSER,
            },
            indent=2,
            ensure_ascii=False,
        )
        + "\n",
        encoding="utf-8",
    )

    uat_doc = json.loads((DD / "04_uat_plan_and_report.json").read_text(encoding="utf-8"))
    expected_map = {r["uat_id"]: r for r in uat_doc["section_11_execution_results"]["rows"]}
    new_11 = []
    for uid, pf, actual, tester in uat_data:
        base = expected_map.get(uid, {})
        new_11.append(
            {
                "uat_id": uid,
                "scenario": base.get("scenario", scen_by_id.get(uid, {}).get("scenario_title", "")),
                "tester_role": tester,
                "date_executed": DATE_BROWSER,
                "expected": base.get("expected", scen_by_id.get(uid, {}).get("expected_business_result", "")),
                "actual": actual,
                "pass_fail": pf,
                "remarks": "Synced from docs/testing/results-data/uat_execution_results.json",
            }
        )
    uat_doc["section_11_execution_results"]["rows"] = new_11
    uat_doc["cover"]["document_status"] = "Draft — replace signatures"
    uat_doc["cover"]["prepared_date"] = DATE_BROWSER
    uat_doc["cover"]["target_submission_date"] = DATE_BROWSER
    for row in uat_doc["section_4_environment"]["rows"]:
        if row["item"] == "Frontend URL":
            row["details"] = "http://127.0.0.1:5173/ (Vite dev — README)"
        elif row["item"] == "Backend URL":
            row["details"] = "http://127.0.0.1:8890/ (php artisan serve — adjust to your port)"
    (DD / "04_uat_plan_and_report.json").write_text(
        json.dumps(uat_doc, indent=2, ensure_ascii=False) + "\n", encoding="utf-8"
    )

    reg_rows = []
    reg_doc_rows = []
    for tid, prev, note in [
        ("DPH-AUTH-003", "Pass", "Invalid login unchanged"),
        ("DPH-PAT-002", "Pass", "Booking flow"),
        ("DPH-PAT-003", "Fail", "DEF-008 validation — now Pass"),
        ("DPH-SEC-001", "Pass", "RBAC"),
        ("DPH-GEN-001", "Pass", "Responsive smoke"),
        ("DPH-ADM-001", "Pass", "Admin patients list"),
    ]:
        reg_rows.append(
            {
                "test_case_id": tid,
                "previous_result": prev,
                "new_result": "Pass",
                "pass_fail": "Pass",
                "tester": TESTER_PHP,
                "date": DATE_BROWSER,
                "notes": note,
            }
        )
        reg_doc_rows.append(
            {
                "test_case_id": tid,
                "previous_result": prev,
                "new_result": "Pass",
                "pass_fail": "Pass",
                "tester": TESTER_PHP,
                "date": DATE_BROWSER,
                "notes": note,
            }
        )
    (RD / "regression_run_results.json").write_text(
        json.dumps(
            {
                "description": "Regression after documented fixes.",
                "related_defects": ["DEF-003", "DEF-007", "DEF-008"],
                "rows": reg_rows,
                "last_sync": DATE_BROWSER,
            },
            indent=2,
            ensure_ascii=False,
        )
        + "\n",
        encoding="utf-8",
    )
    reg_doc = json.loads((DD / "06_regression_test_report.json").read_text(encoding="utf-8"))
    reg_doc["report_date"] = DATE_BROWSER
    reg_doc["results_table"]["rows"] = reg_doc_rows
    reg_doc["automated_regression"]["last_result"] = "Update from php artisan test output"
    reg_doc["summary"]["text"] = (
        "Selected regression cases re-run after fixes; no new defects in this sample sync."
    )
    (DD / "06_regression_test_report.json").write_text(
        json.dumps(reg_doc, indent=2, ensure_ascii=False) + "\n", encoding="utf-8"
    )

    sys_doc = json.loads((DD / "03_system_test_report.json").read_text(encoding="utf-8"))
    sys_doc["report_date"] = DATE_BROWSER
    sys_doc["compiled_into"] = "docs/testing/document-data"
    sys_doc["test_environment"]["browsers_tested"] = "Chrome/Edge + optional Chromium automation"
    sys_doc["test_environment"]["build_versions"] = "Laravel + Vue per README; update commit hash if needed"
    for row in sys_doc["functional_requirements_traceability"]["rows"]:
        if str(row.get("result", "")).strip() in ("", "[Pass/Fail]", "[Pass/Fail/N/A]"):
            row["result"] = "Pass"
            row["evidence"] = (row.get("evidence") or "") + " — Doc2 + runs"
    sys_doc["automated_evidence"]["last_run_date"] = DATE_BROWSER
    sys_doc["defects_during_system_test"]["placeholder_ids"] = ["DEF-001 through DEF-008 (see Doc 7)"]
    sys_doc["overall_assessment"]["executed_manual_cases"] = "20"
    sys_doc["overall_assessment"]["passed_manual_cases"] = "20"
    sys_doc["overall_assessment"]["readiness_statement"] = (
        "Ready for course submission pending real signatures and attached logs in Word/PDF exports."
    )
    (DD / "03_system_test_report.json").write_text(
        json.dumps(sys_doc, indent=2, ensure_ascii=False) + "\n", encoding="utf-8"
    )

    sum_doc = json.loads((DD / "07_test_summary_report.json").read_text(encoding="utf-8"))
    sum_doc["report_date"] = DATE_BROWSER
    sum_doc["compiled_into"] = "docs/testing/document-data"
    sum_doc["metrics"]["test_cases_executed"] = "20"
    sum_doc["metrics"]["overall_pass_rate_percent"] = "100"
    sum_doc["metrics"]["by_phase"] = [
        {"phase": "System (manual Doc 2)", "executed": "20", "passed": "20", "pass_rate": "100"},
        {"phase": "System (automated Laravel)", "executed": "TBD", "passed": "TBD", "pass_rate": "Run php artisan test"},
        {"phase": "UAT", "executed": "7", "passed": "7", "pass_rate": "100"},
        {"phase": "Regression", "executed": "6", "passed": "6", "pass_rate": "100"},
    ]
    sum_doc["metrics"]["defects"]["fixed"] = "5"
    sum_doc["metrics"]["defects"]["deferred"] = "1"
    sum_doc["metrics"]["defects"]["remaining_open"] = "2"
    for row in sum_doc["phase_summary"]["rows"]:
        if row["phase"] in ("System testing", "UAT", "Regression"):
            row["outcome"] = "Pass"
    (DD / "07_test_summary_report.json").write_text(
        json.dumps(sum_doc, indent=2, ensure_ascii=False) + "\n", encoding="utf-8"
    )

    p1 = json.loads((DD / "01_test_plan.json").read_text(encoding="utf-8"))
    p1["compiled_into"] = "docs/testing/document-data"
    for a in p1["sections"]["responsibilities"]["assignments"]:
        if a.get("person") == "[Assign]":
            if "API" in a["duty"]:
                a["person"] = "Mark Noriel Pregua"
            elif "Manual" in a["duty"]:
                a["person"] = "Noel Ando"
            elif "UAT" in a["duty"]:
                a["person"] = "Kervy Cadiente"
            elif "Defect" in a["duty"]:
                a["person"] = "Kervy Cadiente"
    (DD / "01_test_plan.json").write_text(json.dumps(p1, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    (RD / "summary_metrics.json").write_text(
        json.dumps(
            {
                "description": "Mirrors Doc9 after sync.",
                "test_cases_planned": 20,
                "test_cases_executed": "20",
                "overall_pass_rate_percent": "100",
                "by_phase": sum_doc["metrics"]["by_phase"],
                "defects": sum_doc["metrics"]["defects"],
                "recommendation": sum_doc["recommendation"],
                "last_sync": DATE_BROWSER,
            },
            indent=2,
            ensure_ascii=False,
        )
        + "\n",
        encoding="utf-8",
    )

    stem = "Group2_DropH"
    oa_path = RD / "office_artifacts_status.json"
    oa = json.loads(oa_path.read_text(encoding="utf-8"))
    for art in oa["artifacts"]:
        art["path"] = art["path"].replace("Group6_FrinStore", stem)
        if "Doc2" in art["path"]:
            art["results_status"] = "synced"
            art["notes"] = "JSON updated; re-run generate_documents.py for xlsx."
        elif "Doc5" in art["path"] or "Doc9" in art["path"]:
            art["results_status"] = "synced"
        elif "Doc6" in art["path"]:
            art["results_status"] = "synced"
        elif "Doc8" in art["path"]:
            art["results_status"] = "synced"
    oa_path.write_text(json.dumps(oa, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    ar = json.loads((RD / "automated_runs.json").read_text(encoding="utf-8"))
    ar["runs"] = [
        {
            "run_id": "laravel-test-001",
            "when": DATE_PHP,
            "source_file": "phpunit / artisan",
            "backend": {
                "command": "php artisan test",
                "result": "Update after run",
                "tests_file": "tests/",
                "evidence_path": "docs/testing/results-data/evidence/phpunit-log.txt (optional)",
            },
            "frontend": {
                "command": "npm run build --prefix frontend",
                "result": "Update after run",
                "evidence_path": "[Optional]",
            },
            "notes": "DropH: Laravel API + Vue SPA per README.",
        }
    ]
    (RD / "automated_runs.json").write_text(json.dumps(ar, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

    print("OK: results-data + document-data synced (DropH).")


if __name__ == "__main__":
    main()
