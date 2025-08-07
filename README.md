
# VOYA Voice - Enterprise Voice Communication Platform

**Affordable, Localized Voice Infrastructure for African Businesses**

## 🎯 Project Overview

VOYA Voice is a comprehensive VOIP communication platform built specifically for African SMEs, providing professional call routing, IVR systems, call recording, and analytics without the high costs of international providers like Twilio.

### Key Features

-   **SIP Account Management** - Create and manage SIP extensions
-   **IVR Builder** - Visual call flow designer with local language support
-   **Call Routing** - Intelligent call distribution to agents
-   **Call Recording** - Automatic recording with playback capabilities
-   **Analytics Dashboard** - Real-time call metrics and reporting
-   **WebRTC Client** - Browser-based calling interface
-   **Multi-tenant Architecture** - Support for multiple organizations

## 🏗️ Architecture Overview

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[Next.js Admin Dashboard]
        B[WebRTC Client]
        C[Mobile Apps]
    end
    
    subgraph "API Gateway"
        D[Load Balancer/Reverse Proxy]
    end
    
    subgraph "Backend Services"
        E[Laravel API]
        F[Auth Service]
        G[Notification Service]
    end
    
    subgraph "VOIP Infrastructure"
        H[Asterisk Cluster]
        I[SIP Registrar]
        J[Media Server]
    end
    
    subgraph "Data Layer"
        K[(PostgreSQL)]
        L[(Redis Cache)]
        M[(File Storage)]
    end
    
    subgraph "Monitoring & Logs"
        N[Elasticsearch]
        O[Kibana]
        P[Prometheus]
    end
    
    A --> D
    B --> D
    C --> D
    D --> E
    E --> F
    E --> G
    E --> K
    E --> L
    H --> K
    H --> M
    E --> H
    E --> N
    H --> N

```

## 🛠️ Technology Stack

### Frontend

-   **Framework**: Next.js 14 (App Router)
-   **UI Library**: Tailwind CSS + Shadcn/UI
-   **State Management**: Zustand
-   **WebRTC**: JsSIP
-   **Real-time**: Socket.IO Client
-   **Forms**: React Hook Form + Zod

### Backend

-   **Framework**: Laravel 11
-   **Database**: PostgreSQL 15
-   **Cache**: Redis 7
-   **Queue**: Laravel Horizon (Redis)
-   **Search**: Elasticsearch 8
-   **File Storage**: MinIO (S3 Compatible)

### VOIP Infrastructure

-   **PBX**: Asterisk 20 LTS
-   **Protocol**: PJSIP
-   **Media**: RTP/SRTP
-   **WebRTC**: JsSIP + STUN/TURN

### DevOps & Infrastructure

-   **Containerization**: Docker + Docker Compose
-   **Reverse Proxy**: Traefik
-   **Monitoring**: Prometheus + Grafana
-   **Logging**: ELK Stack
-   **CI/CD**: GitHub Actions

## 🚀 Quick Start

### Prerequisites

-   Docker & Docker Compose
-   Node.js 18+ (for local development)
-   Git

### 1. Clone Repository

```bash
git clone https://github.com/your-org/voya-voice.git
cd voya-voice

```

### 2. Environment Setup

```bash
# Copy environment files
cp .env.example .env
cp frontend/.env.example frontend/.env.local
cp backend/.env.example backend/.env

# Generate application keys
./scripts/setup.sh

```

### 3. Start Development Environment

```bash
# Start all services
docker-compose up -d

# Install dependencies
docker-compose exec backend composer install
docker-compose exec frontend npm install

# Run database migrations
docker-compose exec backend php artisan migrate --seed

```

### 4. Access Applications

-   **Admin Dashboard**: http://localhost:3000
-   **API Documentation**: http://localhost:8000/docs
-   **Asterisk Manager**: http://localhost:8080
-   **Monitoring**: http://localhost:9090 (Prometheus), http://localhost:3001 (Grafana)

## 📁 Project Structure

```
voya-voice/
├── frontend/                   # Next.js application
│   ├── src/
│   │   ├── app/               # App router pages
│   │   ├── components/        # Reusable components
│   │   ├── lib/              # Utilities and configurations
│   │   ├── hooks/            # Custom React hooks
│   │   └── types/            # TypeScript definitions
│   ├── public/               # Static assets
│   └── package.json
├── backend/                   # Laravel application
│   ├── app/
│   │   ├── Http/             # Controllers, middleware, requests
│   │   ├── Models/           # Eloquent models
│   │   ├── Services/         # Business logic services
│   │   ├── Jobs/             # Queue jobs
│   │   └── Events/           # Event classes
│   ├── database/
│   │   ├── migrations/       # Database migrations
│   │   └── seeders/          # Database seeders
│   ├── routes/               # API routes
│   └── tests/                # PHPUnit tests
├── asterisk/                 # Asterisk configuration
│   ├── config/               # Asterisk config files
│   ├── sounds/              # Audio files
│   └── scripts/             # AGI scripts
├── infrastructure/           # Docker & deployment configs
│   ├── docker/              # Dockerfiles
│   ├── nginx/               # Nginx configurations
│   └── monitoring/          # Monitoring configurations
├── docs/                    # Project documentation
├── scripts/                 # Utility scripts
├── docker-compose.yml       # Development environment
├── docker-compose.prod.yml  # Production environment
└── README.md

```

## 🔧 Development Workflow

### Backend Development

```bash
# Start backend services
docker-compose up -d postgres redis asterisk

# Run Laravel development server
cd backend
php artisan serve

# Run tests
php artisan test
php artisan test --coverage

# Code quality checks
./vendor/bin/pint  # Code formatting
./vendor/bin/phpstan analyze  # Static analysis

```

### Frontend Development

```bash
# Start frontend development server
cd frontend
npm run dev

# Run tests
npm run test
npm run test:e2e

# Code quality checks
npm run lint
npm run type-check

```

### Database Management

```bash
# Create new migration
docker-compose exec backend php artisan make:migration create_table_name

# Run migrations
docker-compose exec backend php artisan migrate

# Seed database
docker-compose exec backend php artisan db:seed

# Reset database
docker-compose exec backend php artisan migrate:fresh --seed

```

## 🏛️ Architecture Patterns

### Backend Architecture

-   **Repository Pattern**: Data access abstraction
-   **Service Layer**: Business logic encapsulation
-   **Event-Driven**: Loosely coupled components via Laravel Events
-   **Queue-Based**: Asynchronous processing for heavy operations
-   **Multi-tenancy**: Organization-based data isolation

### Frontend Architecture

-   **Component-Based**: Reusable UI components
-   **Custom Hooks**: Business logic abstraction
-   **Type Safety**: Full TypeScript implementation
-   **State Management**: Zustand for global state
-   **Error Boundaries**: Graceful error handling

### VOIP Architecture

-   **Asterisk Cluster**: High availability PBX setup
-   **SIP Registration**: Centralized user management
-   **Media Handling**: Optimized RTP routing
-   **AGI Scripts**: Custom call handling logic

## 🔐 Security Implementation

### Authentication & Authorization

-   **JWT Tokens**: Stateless authentication
-   **Role-Based Access**: Granular permissions
-   **API Rate Limiting**: Prevent abuse
-   **CORS Configuration**: Cross-origin protection

### VOIP Security

-   **SIP TLS**: Encrypted signaling
-   **SRTP**: Secure media transmission
-   **Fail2Ban**: Intrusion prevention
-   **Firewall Rules**: Network-level protection

### Data Security

-   **Encryption**: Database and file encryption
-   **Audit Logging**: Complete activity tracking
-   **Input Validation**: XSS and injection prevention
-   **Secure Headers**: OWASP recommendations

## 📊 Monitoring & Observability

### Application Monitoring

-   **Health Checks**: Endpoint monitoring
-   **Performance Metrics**: Response time tracking
-   **Error Tracking**: Exception monitoring
-   **User Analytics**: Usage patterns

### Infrastructure Monitoring

-   **System Metrics**: CPU, memory, disk usage
-   **Network Monitoring**: Bandwidth and latency
-   **Container Health**: Docker container status
-   **Database Performance**: Query optimization

### VOIP Monitoring

-   **Call Quality**: Jitter, latency, packet loss
-   **SIP Statistics**: Registration and call success rates
-   **Media Quality**: Audio quality metrics
-   **Capacity Planning**: Concurrent call limits

## 🧪 Testing Strategy

### Backend Testing

```bash
# Unit tests
php artisan test --testsuite=Unit

# Feature tests
php artisan test --testsuite=Feature

# Integration tests
php artisan test --testsuite=Integration

```

### Frontend Testing

```bash
# Unit tests
npm run test:unit

# Integration tests
npm run test:integration

# E2E tests
npm run test:e2e

```

### VOIP Testing

-   **SIP Testing**: Automated SIP scenario testing
-   **Load Testing**: Concurrent call simulation
-   **Audio Quality**: Automated quality assessment

## 📦 Deployment

### Development Deployment

```bash
# Start all services
docker-compose up -d

# View logs
docker-compose logs -f

```

### Production Deployment

```bash
# Build production images
docker-compose -f docker-compose.prod.yml build

# Deploy with secrets
docker-compose -f docker-compose.prod.yml up -d

# Run production migrations
docker-compose -f docker-compose.prod.yml exec backend php artisan migrate --force

```

### Scaling Considerations

-   **Horizontal Scaling**: Load balancer configuration
-   **Database Scaling**: Read replicas and sharding
-   **Cache Scaling**: Redis cluster setup
-   **VOIP Scaling**: Asterisk cluster management

## 🚦 API Documentation

### Authentication

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}

```

### SIP Account Management

```http
GET /api/sip-accounts
Authorization: Bearer {token}

POST /api/sip-accounts
Authorization: Bearer {token}
Content-Type: application/json

{
  "username": "1001",
  "password": "secure_password",
  "display_name": "John Doe"
}

```

### Call Management

```http
GET /api/call-logs?from=2024-01-01&to=2024-01-31
Authorization: Bearer {token}

POST /api/calls/initiate
Authorization: Bearer {token}
Content-Type: application/json

{
  "from": "1001",
  "to": "1002",
  "caller_id": "Support Team"
}

```

## 🤝 Contributing

### Development Setup

1.  Fork the repository
2.  Create feature branch: `git checkout -b feature/amazing-feature`
3.  Install dependencies: `./scripts/setup.sh`
4.  Make changes and test: `npm test && php artisan test`
5.  Commit changes: `git commit -m 'Add amazing feature'`
6.  Push to branch: `git push origin feature/amazing-feature`
7.  Create Pull Request

### Code Standards

-   **PHP**: PSR-12 + Laravel conventions
-   **TypeScript**: ESLint + Prettier configuration
-   **Commits**: Conventional Commits specification
-   **Documentation**: Clear inline comments and README updates

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](https://claude.ai/chat/LICENSE) file for details.

## 🆘 Support

-   **Documentation**: [docs/](https://claude.ai/chat/docs/)
-   **Issues**: [GitHub Issues](https://github.com/your-org/voya-voice/issues)
-   **Discussions**: [GitHub Discussions](https://github.com/your-org/voya-voice/discussions)
-   **Email**: support@voyavoice.com

## 🎯 Roadmap

### Phase 1 (Q1 2025)

-   [ ] Core VOIP functionality
-   [ ] Basic IVR builder
-   [ ] User management system
-   [ ] Call logging and recording

### Phase 2 (Q2 2025)

-   [ ] Advanced IVR features
-   [ ] WebRTC client
-   [ ] Analytics dashboard
-   [ ] Mobile applications

### Phase 3 (Q3 2025)

-   [ ] AI-powered features
-   [ ] Multi-language support
-   [ ] Enterprise integrations
-   [ ] Advanced monitoring

----------

**Built with ❤️ for African businesses by the VOYA Voice team**