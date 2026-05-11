# SmartOps Dashboard

SmartOps Dashboard is a containerized Laravel-based operational management system designed to simulate real-world infrastructure and business operation environments.

The project demonstrates fullstack development, Docker-based deployment, CI/CD implementation, inventory management, device monitoring, operational alerting, and centralized activity tracking within a production-style architecture.

---

# Overview

SmartOps Dashboard combines operational monitoring and inventory management into a centralized dashboard system.

The application is designed to simulate operational workflows commonly found in small-to-medium business environments, providing visibility into infrastructure status, inventory movement, and operational activities.

This project also demonstrates practical DevOps implementation including:

- Docker containerization
- Multi-service orchestration
- CI/CD automation
- Environment-based configuration
- Deployment-ready application structure

The goal of this project is not only feature development, but also operational reliability, maintainability, and deployment consistency.

---

# Features

## Authentication System

- User login/logout
- Session-based authentication
- Protected dashboard access

## Inventory Management

- Add inventory items
- Edit and update stock
- Delete inventory items
- Product category management
- Stock quantity tracking
- Low stock warning indicators

## Device Monitoring

- Monitor device status
- Online/offline indicators
- Temperature monitoring
- Last activity tracking
- Infrastructure overview dashboard

## Operational Dashboard

- Total inventory summary
- Low stock statistics
- Online device statistics
- Warning notification cards
- Operational overview widgets

## Activity Logging

- User activity history
- Stock update logs
- Device status change logs
- Timestamp tracking

## Responsive Interface

- Mobile-friendly dashboard
- Clean operational UI
- Responsive navigation layout

---

# Tech Stack

- Laravel 11
- PHP 8+
- SQLite
- Blade
- Tailwind CSS
- Chart.js
- Laravel Breeze Authentication
- Docker
- Docker Compose
- Nginx
- GitHub Actions (CI/CD)

---

# Architecture

```text
Client Browser
       ↓
Nginx Container
       ↓
Laravel App Container (PHP-FPM)
       ↓
SQLite Database