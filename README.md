# Lapango - Online Sports Field Booking Platform

## Project Description

Lapango is a comprehensive online platform designed to streamline the booking and management of sports fields. It connects sports enthusiasts (customers) with field owners/managers, offering features such as multi-role access, field CRUD operations, scheduling, customer bookings, manual payment processing, WhatsApp notifications, and reporting. The platform aims to provide a secure, stable, and user-friendly experience for all stakeholders.

## Roles & Features

Lapango supports three primary user roles, each with specific functionalities:

### 1. Admin
*   **Dashboard:** Overview of platform activities (total owners, fields, bookings, revenue).
*   **Owner Management:** CRUD operations for owner accounts (create, view, edit, toggle status).
*   **Field Management:** CRUD operations for all sports fields across owners.
*   **Booking Management:** View and manage all bookings.
*   **Payment Verification:** Verify all payment proofs uploaded by customers.
*   **Reporting:** Generate and export reports (PDF/Excel) for bookings and revenue.
*   **Settings:** Manage platform-wide settings (if implemented).

### 2. Owner
*   **Dashboard:** Overview of their own fields' performance (total bookings, daily bookings, total revenue).
*   **Field Management:** Manage their own sports fields (CRUD, toggle status).
*   **Schedule Management:** Create and manage schedules for their fields.
*   **Booking Management:** View and manage bookings for their own fields.
*   **Payment Verification:** Verify payment proofs for bookings on their fields.
*   **Reporting:** Generate and export reports (PDF/Excel) for their own fields' bookings and revenue.

### 3. Pelanggan (Customer)
*   **Homepage:** Browse available sports fields.
*   **Field Details:** View detailed information about a specific field and its available schedules.
*   **Booking:** Create new bookings for desired time slots.
*   **My Bookings:** View their booking history.
*   **Payment Upload:** Upload proof of payment for their bookings.
*   **Profile Management:** Update personal information.

## System Flow

The core system flow revolves around booking a sports field and managing its payment:

1.  **Field Browsing & Selection:** Customers browse available fields and select a desired field.
2.  **Schedule Viewing:** Customers view the available time slots for the selected field.
3.  **Booking Creation:** Customers create a booking for a specific time slot, and the booking status is set to `pending`.
4.  **Payment Upload:** Customers upload their proof of payment, updating the booking status to `dibayar` (paid, awaiting verification).
5.  **Payment Verification:** Owners (for their fields) or Admins (for all fields) review the payment proof.
    *   If payment is valid, the booking status is updated to `dikonfirmasi` (confirmed).
    *   If payment is invalid, the booking status is updated to `ditolak` (rejected).
6.  **Booking Completion:** A scheduled task automatically updates `dikonfirmasi` bookings to `selesai` (completed) once their end time has passed.
7.  **WhatsApp Notifications:** Automated WhatsApp messages are sent to customers and owners for key events (booking creation, payment verification).

## Demo Login Information

To explore the platform with different roles, you can use the following credentials (assuming seeders have been run):

**Admin:**
*   **Email:** `admin@example.com`
*   **Password:** `password`

**Owner:**
*   **Email:** `owner@example.com`
*   **Password:** `password`

**Pelanggan (Customer):**
*   **Email:** `user@example.com`
*   **Password:** `password`

---

**Note:** For local development, ensure you have set up your `.env` file correctly, run migrations, and seeded the database. You will also need to configure a WhatsApp messaging service if you wish to test notifications.
