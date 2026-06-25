# ZuZu OS v1.1

**Non-custodial trust infrastructure platform that digitizes ROSCA/Ajo communities.**

> *Observe Money. Never Touch Money.*

## Design Principles

- **Observe money.** Never move money.
- **Verify events.** Never custody assets.
- **Build trust.** Never become the treasurer.

## Architecture

```
                    Frontend
                 (Next.js PWA)
                        │
                        ▼
                 API Gateway Layer
                        │
──────────────────────────────────
Identity Domain    │  Cohorts Domain
Constitution Domain│  Cycles Domain
Treasury Visibility│  Verification Domain
Governance Domain  │  Reputation Domain
Messaging Domain   │  Analytics Domain
──────────────────────────────────
                        │
                 Event Bus
                        │
                        ▼
                  PostgreSQL
                        │
                    Redis Cache
                        │
                  Object Storage
```

## Technology Stack

### Frontend
- **Framework**: Next.js 15
- **Language**: TypeScript
- **UI**: Shadcn
- **Styling**: TailwindCSS
- **Realtime**: Laravel Reverb
- **PWA**: Enabled

### Backend
- **Framework**: Laravel 12
- **Auth**: Sanctum
- **Queues**: Redis
- **Realtime**: Laravel Reverb
- **Search**: Meilisearch
- **Notifications**: Resend, Twilio, FCM
- **Storage**: S3
- **Database**: PostgreSQL

## Quick Start

### Prerequisites
- Docker & Docker Compose
- Node.js 20+
- PHP 8.2+ (for local development)

### Installation

1. Clone the repository:
```bash
git clone https://github.com/your-org/zuzu.git
cd zuzu
```

2. Start the development environment:
```bash
docker-compose up -d
```

3. Install backend dependencies:
```bash
docker-compose exec backend composer install
```

4. Run database migrations:
```bash
docker-compose exec backend php artisan migrate
```

5. Install frontend dependencies:
```bash
cd frontend
npm install
```

6. Start the frontend:
```bash
npm run dev
```

### Access Points
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000/api
- **Mailpit**: http://localhost:8025
- **Meilisearch**: http://localhost:7700

## Development

### Backend Commands
```bash
# Run tests
docker-compose exec backend php artisan test

# Run migrations
docker-compose exec backend php artisan migrate

# Create a new domain
docker-compose exec backend php artisan make:model Domains/NewDomain/Models/ModelName -mrs
```

### Frontend Commands
```bash
# Run tests
npm test

# Build for production
npm run build

# Lint
npm run lint
```

## Project Structure

```
ZuZu/
├── backend/                    # Laravel 12 API
│   ├── app/
│   │   ├── Domains/           # Bounded contexts
│   │   │   ├── Identity/
│   │   │   ├── Cohorts/
│   │   │   ├── Constitution/
│   │   │   ├── Cycles/
│   │   │   ├── TreasuryVisibility/
│   │   │   ├── Verification/
│   │   │   ├── Governance/
│   │   │   ├── Reputation/
│   │   │   ├── Messaging/
│   │   │   └── Analytics/
│   │   ├── Http/
│   │   └── Services/
│   ├── database/
│   │   └── migrations/
│   └── routes/
├── frontend/                   # Next.js 15 PWA
│   ├── src/
│   │   ├── app/
│   │   ├── components/
│   │   ├── lib/
│   │   └── types/
│   └── public/
├── docker/                     # Docker configurations
│   ├── php/
│   └── node/
└── docker-compose.yml
```

## Bounded Contexts

| Domain | Responsibility | Key Entities |
|--------|---------------|--------------|
| Identity | Authentication, profiles, badges | User, Verification, Badge, Device |
| Cohorts | Group creation, memberships | Cohort, Membership, Role, Invitation |
| Constitution | Rules, amendments | Constitution, Rule, Amendment, Template |
| Cycles | Contribution rounds | Cycle, ContributionSchedule, BeneficiaryOrder |
| TreasuryVisibility | Bank observation | TreasuryAccount, Institution, BankConnection |
| Verification | Transaction matching | VerificationEvent, TransactionMatch |
| Governance | Voting, disputes | Vote, Proposal, Dispute, Resolution |
| Reputation | Trust scores | TrustScore, Badge, Endorsement |
| Messaging | Chat, notifications | Conversation, Message, Notification |
| Analytics | Platform health | HealthMetric, Insight, FraudSignal |

## API Endpoints

### Authentication
- `POST /api/register` - Create account
- `POST /api/login` - Sign in
- `POST /api/logout` - Sign out

### Cohorts
- `GET /api/cohorts` - List user's cohorts
- `POST /api/cohorts` - Create cohort
- `GET /api/cohorts/{id}` - Get cohort details
- `PATCH /api/cohorts/{id}` - Update cohort

### Members
- `GET /api/cohorts/{id}/members` - List members
- `POST /api/cohorts/{id}/members` - Add member
- `DELETE /api/cohorts/{id}/members/{member}` - Remove member

### Cycles
- `GET /api/cycles` - List cycles
- `POST /api/cycles` - Create cycle
- `GET /api/cycles/{id}` - Get cycle details

### Proposals & Voting
- `GET /api/proposals` - List proposals
- `POST /api/proposals` - Create proposal
- `POST /api/proposals/{id}/vote` - Cast vote

### Treasury
- `POST /api/plaid/link` - Create Plaid link token
- `POST /api/plaid/exchange` - Exchange public token
- `GET /api/treasury/accounts` - List accounts
- `GET /api/treasury/transactions` - List transactions

### Verification
- `GET /api/verifications` - List verification events
- `GET /api/reconciliation/report` - Get reconciliation report

## Compliance

ZuZu MUST NEVER:
- Hold funds
- Initiate transfers
- Guarantee returns
- Lend money
- Pool assets
- Act as escrow
- Become fiduciary

ZuZu ONLY:
- Observe
- Verify
- Notify
- Reconcile
- Govern
- Measure trust

## License

Proprietary - All rights reserved.

## North Star

```
Money belongs to communities.
Truth belongs to the ledger.
Trust belongs to ZuZu.
```
