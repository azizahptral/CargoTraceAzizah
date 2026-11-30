# CargoTrace — Southeast Asia Regional Shipment Visibility & Tracking Platform

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-Matcha%20Green-emerald.svg)](https://tailwindcss.com)
[![Coverage](https://img.shields.io/badge/Scope-Southeast%20Asia%20(ASEAN)-emerald.svg)]()

> Final Project / UAS Web Programming 2: Software portfolio project demonstrating advanced business rules, lifecycle status transitions, deterministic ETA delay calculations, interactive OpenStreetMap transit maps, and REST API contracts focused on **Southeast Asia (ASEAN) Regional Shipping Corridors**.

---

## 🍵 Visual Theme: Light Matcha Green (Hijau Matcha Muda)
Designed with a professional modern logistics dashboard UI:
- Primary Brand: Matcha 600 (`#467d3e`), Matcha 500 (`#5c9c52`), Matcha 400 (`#7eb675`)
- Subtle Surfaces: Matcha 50 (`#f4f8f3`), Matcha 100 (`#e5f0e3`), Border (`#cce2c9`)
- Layout: Full-Height **Fixed Left Sidebar Navigation** with smooth responsiveness.

---

## 🌏 Southeast Asia (ASEAN) Maritime Corridors & Hubs

1. **Strategic Regional Ports**:
   - 🇮🇩 **Port of Tanjung Priok** (Jakarta, Indonesia) — Main export gateway
   - 🇮🇩 **Port of Tanjung Perak** (Surabaya, Indonesia) — Eastern Indonesia maritime hub
   - 🇸🇬 **Port of Singapore (PSA Hub)** (Singapore) — World leading transshipment hub
   - 🇲🇾 **Port Klang (Westports)** (Selangor, Malaysia) — Strait of Malacca premier terminal
   - 🇹🇭 **Port of Laem Chabang** (Chonburi/Bangkok, Thailand) — Gulf of Thailand deep-sea hub
   - 🇻🇳 **Cat Lai Port** (Ho Chi Minh City, Vietnam) — Mekong delta industrial corridor

2. **Regional Container Carriers**:
   - **Ocean Network Express (ONE)** — ASEAN Regional Liners
   - **Samudera Shipping Line** — Inter-island & Southeast Asia feeder operator
   - **Regional Container Lines (RCL)** — Bangkok, Singapore, Jakarta, & Vietnam coastal loops

---

## 🚀 Key Features Built to Specification

1. **Role-Based Access Control (RBAC)**:
   - **Administrator**: User management & role assignment, carrier & location master data, global shipment overview, immutable audit logs.
   - **Logistics Operator**: Create & update shipments, register tracking checkpoints, raise & manage exceptions.
   - **Customer**: Strict data scoping (can only view shipments, timeline, route maps, and notifications belonging to them).

2. **Shipment Lifecycle Engine & Business Rules**:
   - Status transitions strictly enforced via `ShipmentService`:
     $$\text{CREATED} \rightarrow \text{BOOKED} \rightarrow \text{PICKED\_UP} \rightarrow \text{IN\_TRANSIT} \rightarrow \text{DELIVERED}$$
   - Exceptional branching: `CUSTOMS_HOLD`, `CANCELLED`. Terminal states (`DELIVERED`, `CANCELLED`) cannot be overwritten.

3. **Deterministic ETA & Delay Engine**:
   - Calculates delay dynamically based on Expected Arrival vs Checkpoint/Current time:
     - $0 - 6\text{ hours}$: `LOW` severity
     - $> 6 - 24\text{ hours}$: `MEDIUM` severity
     - $> 24\text{ hours}$: `HIGH` severity
   - Configurable in `config/cargotrace.php` or `.env`.

4. **Interactive Leaflet.js Map + OpenStreetMap**:
   - Plotted across Southeast Asian waters (Java Sea, Malacca Strait, South China Sea, Gulf of Thailand).

5. **External Weather API Integration**:
   - Integrated with **Open-Meteo API** to fetch live temperature and wind speed for destination ports in Southeast Asia.

---

## 🔑 Demo Accounts (Ready to Test)

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@cargotrace.com` | `password123` |
| **Logistics Operator** | `operator@cargotrace.com` | `password123` |
| **Customer (PT Global Maju)** | `customer@cargotrace.com` | `password123` |
| **Customer (Citra Pratama)** | `citra@customer.com` | `password123` |

---

## 📦 REST API Endpoints Contract

All protected endpoints require `Authorization: Bearer <token>`.

### Authentication
- `POST /api/register` — Register a new account (role strictly customer)
- `POST /api/login` — Sign in and receive Sanctum Bearer token
- `POST /api/logout` — Revoke token
- `GET /api/user` — Get authenticated user details

### Shipments & Visibility
- `GET /api/shipments` — List shipments (filtered & paginated)
- `POST /api/shipments` — Create shipment (Operator/Admin only)
- `GET /api/shipments/{id}` — Get single shipment details + delay analysis
- `PUT/PATCH /api/shipments/{id}` — Update shipment
- `DELETE /api/shipments/{id}` — Delete shipment (Admin only)

### Tracking & Checkpoints
- `GET /api/shipments/{id}/tracking` — Get milestone chronological history
- `POST /api/shipments/{id}/tracking` — Record checkpoint & trigger lifecycle progression

### Exceptions & Delays
- `GET /api/shipments/{id}/exceptions` — List incidents for a shipment
- `POST /api/shipments/{id}/exceptions` — Raise exception (CUSTOMS_HOLD, WEATHER_DELAY, etc.)
- `PATCH /api/exceptions/{id}` — Update exception status (OPEN / INVESTIGATING / RESOLVED)
