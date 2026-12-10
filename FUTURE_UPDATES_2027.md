# Future Updates Roadmap — 2027

Last updated: 10 December 2026

Use this document to resume planning and implementation in 2027. Treat it as a backlog, not a commitment to build every item.

## Current baseline

- Laravel 7 application with Docker, role-based dashboards, student/parent/teacher records, classes, subjects, and attendance.
- Responsive interface with a persistent dark-mode option.
- CBE assessments record school year, term, subject, strand, competency, achievement level, evidence, and next steps.
- Learners can view their own recent assessment progress; parents can view progress for their linked children.
- Student profiles can optionally store a Senior School pathway interest or choice: STEM, Social Sciences, or Arts and Sports Science.
- CBE records are internal school records; they are not submitted to KNEC.

## Suggested priorities

### 1. Confirm school-specific rules

- Confirm whether the target school is public or private, day or boarding, and which grades it serves.
- Verify the current Ministry/KICD/KNEC guidance and the school's approved achievement descriptors, reporting formats, term dates, and pathway process before encoding them.
- Make academic years, terms, and assessment rubrics configurable where schools may differ.

### 2. Improve CBE reporting

- Add assessment correction/review history so updates are attributable.
- Provide learner progress summaries and printable/downloadable term reports.
- Consider a learner portfolio for evidence only after agreeing on file types, storage limits, and access controls.
- Add filters for learner, class, subject, school year, and term.

### 3. Add school operations

- Support progression across PP1–Grade 12 and distinguish pathway interest from confirmed placement.
- Add term calendars, timetables, exam schedules, and attendance summaries.
- Confirm how class streams, campuses, boarding, and school-specific term dates should work before designing the data model.

### 4. Add parent communication

- Start with in-app announcements and a delivery history.
- Add English and Kiswahili message templates and parent/guardian contact preferences.
- Integrate SMS only after selecting a provider and confirming consent, delivery costs, and handling of failed messages.

### 5. Add fees and payments

- Define fee structures, learner statements, receipts, bursaries/waivers, and reconciliation rules with the school.
- A manual payment ledger can precede any payment-gateway integration.
- For M-Pesa, use a provider sandbox first; keep credentials in environment configuration, never in source control.

### 6. Strengthen privacy and inclusion

- Review access permissions, audit logs, retention, backups, and guardian access for learner data.
- If learning accommodations are added, restrict access to staff who need them and avoid collecting unnecessary sensitive details.
- Test low-bandwidth and small-screen usage; assess offline support separately because it affects synchronization and conflict handling.

## Not implemented yet

- Direct KNEC CBA or NEMIS integration.
- SMS-provider or M-Pesa API integration.
- Official Senior School placement decisions or submissions.
- Timetables, school calendars, fee accounting, and accommodation records.

## Starting the next session

1. Review this roadmap against the current code and database migrations.
2. Confirm any changed school or government requirements.
3. Pick one priority and define its users, permissions, and acceptance criteria.
4. Implement a small end-to-end feature, add focused tests, and update this roadmap.

Reference starting points: [KNEC Competency Based Assessment](https://www.knec.ac.ke/competency-based-assessment-cba/index.html) and the [KNEC CBA Portal](https://cba.knec.ac.ke/). Check for current guidance before implementation.

