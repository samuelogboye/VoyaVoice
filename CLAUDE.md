# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

VOYA Voice is an enterprise VOIP communication platform built for African SMEs, providing call routing, IVR systems, call recording, and analytics. This is currently a documentation-only repository containing the project specification.

## Development Commands

Based on the README, the following commands will be used once the codebase is implemented:

### Docker Environment
```bash
# Start all services
docker-compose up -d

# Start production environment  
docker-compose -f docker-compose.prod.yml up -d

# View logs
docker-compose logs -f
```

### Backend (Laravel)
```bash
# Development server
cd backend && php artisan serve

# Run tests
php artisan test
php artisan test --coverage
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
php artisan test --testsuite=Integration

# Code quality
./vendor/bin/pint  # Code formatting
./vendor/bin/phpstan analyze  # Static analysis

# Database operations
php artisan migrate
php artisan migrate --seed
php artisan migrate:fresh --seed
php artisan make:migration create_table_name
```

### Frontend (Next.js)
```bash
# Development server
cd frontend && npm run dev

# Testing
npm run test
npm run test:unit
npm run test:integration
npm run test:e2e

# Code quality
npm run lint
npm run type-check
```

## Architecture Overview

### Technology Stack
- **Frontend**: Next.js 14 (App Router) + Tailwind CSS + Shadcn/UI + Zustand + JsSIP
- **Backend**: Laravel 11 + PostgreSQL + Redis + Laravel Horizon
- **VOIP**: Asterisk 20 LTS + PJSIP + WebRTC
- **Infrastructure**: Docker + Traefik + ELK Stack + Prometheus + Grafana

### Project Structure
```
voya-voice/
├── frontend/                   # Next.js admin dashboard
│   ├── src/app/               # App router pages  
│   ├── src/components/        # Reusable UI components
│   ├── src/lib/              # Utilities and configurations
│   ├── src/hooks/            # Custom React hooks
│   └── src/types/            # TypeScript definitions
├── backend/                   # Laravel API
│   ├── app/Http/             # Controllers, middleware, requests
│   ├── app/Models/           # Eloquent models
│   ├── app/Services/         # Business logic services
│   ├── app/Jobs/             # Queue jobs
│   ├── database/migrations/   # Database migrations
│   └── tests/                # PHPUnit tests
├── asterisk/                 # Asterisk PBX configuration
│   ├── config/               # Asterisk config files
│   └── scripts/             # AGI scripts
└── infrastructure/           # Docker & deployment configs
```

### Key Architectural Patterns
- **Backend**: Repository pattern, service layer, event-driven architecture, queue-based processing, multi-tenancy
- **Frontend**: Component-based architecture, custom hooks, full TypeScript, Zustand state management
- **VOIP**: Asterisk cluster for high availability, centralized SIP registration, optimized RTP routing

### Multi-tenant Architecture
The system is designed with organization-based data isolation for supporting multiple businesses on a single infrastructure.

### Security Implementation
- JWT authentication with role-based access control
- SIP TLS + SRTP for encrypted VOIP communications  
- Database encryption and comprehensive audit logging
- Rate limiting and CORS protection

## Development Workflow

### Testing Strategy
- **Backend**: Unit, feature, and integration tests using PHPUnit
- **Frontend**: Unit, integration, and E2E tests  
- **VOIP**: SIP scenario testing and load testing for concurrent calls

### Code Standards
- **PHP**: PSR-12 + Laravel conventions
- **TypeScript**: ESLint + Prettier configuration
- **Commits**: Conventional Commits specification

## Important Notes

- This repository currently contains only documentation and project specifications
- The actual frontend/, backend/, and asterisk/ directories mentioned in the README do not yet exist
- Development setup commands are aspirational and will be relevant once implementation begins
- The project focuses on providing affordable VOIP infrastructure specifically for African businesses