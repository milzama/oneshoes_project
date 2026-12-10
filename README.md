# OneShoesOneClean

A web-based shoe laundry information system built with **Laravel MVC** for **OneShoesOneClean**, featuring separate `admin` and `customer` (`pelanggan`) access roles.

## Project Purpose

To digitize shoe laundry operations so customers can book services, choose drop-off or pickup methods, pay digitally via QRIS, and track cleaning progress transparently, while enabling admins to manage orders, verify payments, and generate revenue reports efficiently.

## Key Features

- **Authentication & Role Middleware**: Registration, login, and email verification powered by Laravel Breeze, separating `admin` and `pelanggan` dashboards.
- **Multi-Service Booking & Shoe Details**: Customers can select multiple services in a single transaction (up to 20 pairs), add shoe descriptions, and upload condition photos.
- **Handover Options**: Supports **Pick up** (home address or shared location link) and **Drop point** (fixed location at Mawish Coffee, Central Semarang).
- **QRIS Payment (Cashi.id)**: Automatic QRIS generation with payment expiration handling, manual status checking, and automatic webhook confirmation.
- **Progress Tracking & Notifications**: Visual status stepper/timeline with JSON polling and automatic notifications whenever an order status updates.
- **Before/After Proof of Work**: Admins are required to upload before-cleaning and after-cleaning photos before marking an order as `selesai` (Completed).
- **Admin Panel & Reporting**: Statistics dashboard, customer/service/testimonial management, order management (including offline order entry), printable invoices/receipts, and CSV report export.

## System Workflow

1. **Order Placement**: A logged-in customer browses the service catalog, selects one or more services and pair quantities, enters shoe details with an optional photo, and chooses `Pick up` or `Drop point`. The system generates a unique order code (`OSC-YYYYMMDD-XXXX`), sets the initial status to `pending`, and calculates the estimated completion date.
2. **QRIS Checkout**: The customer proceeds to checkout where **CashiGateway** (`POST /api/create-order`) generates a QRIS code. Payment is marked `paid` automatically via the `POST /webhooks/cashi` webhook (verified with HMAC SHA-256), via manual status check on checkout, or through admin verification.
3. **Order Processing by Admin**: The admin updates the order across the status pipeline:
   `pending` (Awaiting Payment) → `diterima` (Received) → `cuci` (Washing) → `pengeringan` (Drying) → `selesai` (Completed).
   Each status change creates an order notification for the customer.
4. **Completion & Documentation**: When transitioning an order to `selesai`, the system enforces uploading both `before_clean_photo` and `after_clean_photo` so customers can review the results on their order detail page.
5. **Receipts & Reports**: Customers can view or print receipts (`NOTA-` for paid orders, `INV-` for unpaid orders), while admins track revenue trends and export CSV reports.

## Tech Stack

- **Backend**: PHP 8.3+, Laravel 13, Laravel Breeze
- **Database**: MySQL
- **Frontend**: Blade, Tailwind CSS, Alpine.js, Vite
- **Payment Gateway**: Cashi.id (QRIS & Webhook)
