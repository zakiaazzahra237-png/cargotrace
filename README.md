# CargoTrace

CargoTrace is a Laravel shipment visibility and operations control tower for international cargo. It demonstrates shipment lifecycle management, tracking history, delay and exception monitoring, role-based access, operational dashboards, a Leaflet map, and a JSON REST API.

## Assignment overview

CargoTrace is an **individual final project (UAS) for Web Programming 2**. The assignment is to design and build a web-based information system for cargo transportation and shipment monitoring. The project presents a centralized control tower where users can manage shipments, follow their progress, review delays and exceptions, and view operational data in one place.

The system demonstrates these assignment objectives:

- Model cargo operations with related customers, carriers, locations, shipments, tracking events, and exceptions.
- Support the shipment lifecycle and keep a history of status changes.
- Give administrators, logistics operators, and customers access to the functions and shipment data relevant to their roles.
- Present operational status through a dashboard, reports, and an interactive route map.
- Provide a JSON REST API for common authentication and cargo-management workflows.

| Assignment area | CargoTrace implementation |
| --- | --- |
| Shipment operations | Create and manage shipments, routes, carriers, and locations. |
| Shipment visibility | Review tracking history, estimated arrival, and simulated vessel positions on a map. |
| Operational control | Monitor delay thresholds, report exceptions, and record their resolution. |
| User roles | Admin manages system data, Operator handles logistics work, and Customer sees their own shipments. |
| Application integration | Use authenticated REST API endpoints and the included Postman collection. |

Tracking positions and telemetry are simulated project data; the application is an academic demonstration and does not connect to physical GPS devices or live carrier systems.

## Requirements

- PHP 8.3+, Composer, Node.js and npm
- SQLite for local development, or MySQL for a shared deployment database

## Local setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Demo accounts created by the seeder:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@cargotrace.com` | `password123` |
| Operator | `operator@cargotrace.com` | `password123` |
| Customer | `budi@globalindotech.com` | `password123` |

These credentials are for local demonstrations only. Change them before exposing a seeded environment to the internet. Do not run the demo seeder on a public production environment.

## Roles

- **Admin:** manage operational records and users, view audit logs, and remove records.
- **Operator:** register shipments, update lifecycle status and tracking events, and report or resolve exceptions.
- **Customer:** view their own shipments, tracking history, dashboard, map and reports.

## Main capabilities

- Lifecycle: `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`; invalid transitions are rejected and delivery is terminal.
- ETA and delay severity are calculated from each route scenario's threshold. Demo scenarios use 12, 18 and 24 hours.
- Operational exceptions create tracking history and customer notifications.
- Dashboard and reports use database records; shipment listings support filters, sorting and server-side pagination.
- Global map uses Leaflet with OpenStreetMap, Esri imagery and CARTO attribution. Search can find shipments locally or geocode a place through OpenStreetMap Nominatim.
- Payments, physical GPS hardware, machine learning and microservices are outside this project's scope.

## REST API

Base path: `/api`. All endpoints except `POST /auth/login` require `Authorization: Bearer <token>` and return JSON. Login returns the plain token once; only its SHA-256 hash is stored. Revoke it using `POST /auth/logout`.

| Method | Endpoint | Access |
| --- | --- | --- |
| POST | `/auth/login` | Public, rate limited |
| GET, POST | `/auth/me`, `/auth/logout` | Authenticated |
| GET, POST, GET id, PUT id, DELETE id | `/shipments` | Read is tenant scoped; writes require Admin/Operator; delete Admin |
| GET | `/shipments/{id}/tracking` | Authenticated, tenant scoped |
| POST | `/shipments/{id}/transition` | Admin/Operator |
| GET, POST, GET id, PUT id, DELETE id | `/carriers` | Read authenticated; writes Admin/Operator; delete Admin |
| GET, POST, GET id, PUT id, DELETE id | `/locations` | Read authenticated; writes Admin/Operator; delete Admin |
| GET, POST, GET id, PUT id, DELETE id | `/exceptions` | Read tenant scoped; writes Admin/Operator; delete Admin |
| POST | `/exceptions/{id}/resolve` | Admin/Operator |
| GET | `/geocode?q=Jakarta` | Authenticated; proxies Nominatim, rate limited |

Shipment list filters: `search`, `status`, `carrier_id`, `origin_id`, `destination_id`, `from`, `to`, `delayed`, `sort`, `direction`, `per_page`. Allowed sort fields are `created_at`, `shipment_number`, `status`, `current_eta`, and `expected_arrival`; page size is capped at 100. Validation errors return 422, missing/invalid token 401, insufficient role 403, and inaccessible customer shipment 404.

Import [`postman/CargoTrace.postman_collection.json`](postman/CargoTrace.postman_collection.json) into Postman. Set `base_url` to the local or deployed address. Run **Login** first; its test script saves the token for the collection.

## Project documentation

- [Architecture and ERD](docs/architecture.md)
- [Data dictionary](docs/data-dictionary.md)
- [UAS brief checklist](docs/uas-checklist.md)

## Tests

```bash
php artisan test --compact
```

Feature tests cover authentication, tenant isolation, lifecycle transitions, role restrictions, exception handling, dashboard access and API behavior.

## Deployment notes

Deployment means publishing the application to a hosting platform so it receives a public HTTPS URL. A hosted Laravel app needs a persistent production database, a secret `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, and a configured `APP_URL`. Build assets with `npm run build`, run migrations with `php artisan migrate --force`, and provision the first administrator through a secure one-time process. Never use the demo passwords on a public deployment.

The Laravel Cloud target still needs a connected Git provider, an authorized Cloud account, region/instance selection, and production database provisioning. See [the deployment checklist](docs/uas-checklist.md#deployment-checklist) before release.
