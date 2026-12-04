# Tomas Oppus MDRRMO Emergency Reporting REST API (Arvie) .

PHP 8.3 + PostgreSQL/PostGIS REST API for the **Municipality of Tomas Oppus, Southern Leyte** MDRRMO Constituents Portal and Command Center.

## Endpoints
- `GET /` — API health check & endpoint index
- `POST /api/incidents/create.php` — Submit emergency incident reports (multipart `FormData` with optional photo <= 5 MB or JSON)
- `GET /api/incidents/list.php` — Retrieve reported incidents for the Command Center
- `GET /api/incidents/view.php?id=<incident_id>` — Retrieve single incident details

## Render Deployment
1. Runtime: **Docker** (uses `Dockerfile`, Apache bound dynamically to `$PORT`).
2. Required environment variable: `DATABASE_URL` (PostgreSQL connection URL; ensure `sql/schema.sql` has been applied).
3. Optional environment variable: `ALLOWED_ORIGIN` (defaults include `https://mdrrmo-constituents-w864.hatchable.site` and `https://tomas-oppus-mdrrmo-soan.hatchable.site`).
