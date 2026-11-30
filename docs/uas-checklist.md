# UAS Delivery Checklist

## Feature coverage

- [x] Shipment lifecycle and terminal delivery state.
- [x] Tracking timeline, route map, ETA and scenario-based delay thresholds.
- [x] Role checks and customer shipment isolation.
- [x] JSON API for auth, shipments, tracking, carriers, locations and exceptions.
- [x] External geocoding through OpenStreetMap Nominatim.
- [x] Data-driven dashboard, filterable/sortable server-paginated shipments.
- [x] Admin can create, edit, deactivate and safely delete route scenario configuration.
- [x] Leaflet with OpenStreetMap, Esri and CARTO tile attribution.
- [x] Automated feature tests and Postman collection.
- [x] README, architecture/ERD and data dictionary.

## Test evidence

- PHPUnit: 26 tests passed, 75 assertions passed (SQLite in-memory, on 30 Nov 2026).
- Vite production asset build completed successfully.
- Laravel API and scenario management routes resolve; Postman collection parses as valid JSON.

## Deployment checklist

- [ ] Verify GitHub repository visibility is public and push the reviewed project changes.
- [ ] Connect a Laravel Cloud account and select the target region and compute size.
- [ ] Provision persistent MySQL in the same region.
- [ ] Configure `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, and database settings as encrypted environment variables.
- [ ] Set build command to `composer install --no-dev && npm run build`; deploy command to `php artisan migrate --force`.
- [ ] Provision the initial administrator securely; do not run the public demo seeder.
- [ ] Deploy, monitor release health, then verify the HTTPS URL, sign-in, map tiles, API authentication and database persistence.
- [ ] Add the final public URL and deployment evidence here after successful deployment.

## Known operational limits

- Map vessel paths/telemetry are seeded simulation data; they are not physical GPS feeds.
- Nominatim is a community service with usage limits; use its attribution and keep lookup volume low.
- The application does not process payments, use machine learning, or use microservices; those are outside the assigned scope.
- Live hosting is not complete until Cloud account authorization, infrastructure choices, a successful deployment and smoke checks are available.
