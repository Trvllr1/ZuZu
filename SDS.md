# ZuZu OS v1.1 — Software Design Specification (SDS)

**Version**: 1.1
**Status**: Implementation in progress (Phase 3)
**Single source of truth for architecture. No separate design docs needed for v1.1.**

> *Observe Money. Never Touch Money.*

---

## Table of Contents

1. [Overview](#1-overview)
2. [Design Principles](#2-design-principles)
3. [Technology Stack](#3-technology-stack)
4. [Architecture](#4-architecture)
5. [Database Schema](#5-database-schema)
6. [Event Architecture](#6-event-architecture)
7. [Bounded Contexts](#7-bounded-contexts)
8. [Frontend Architecture](#8-frontend-architecture)
9. [Notification Engine](#9-notification-engine)
10. [Trust Engine](#10-trust-engine)
11. [API Endpoints](#11-api-endpoints)
12. [Project Structure](#12-project-structure)
13. [Security](#13-security)
14. [Compliance](#14-compliance)
15. [Implementation Phases](#15-implementation-phases)
16. [Future Scope (v2.0+)](#16-future-scope-v20)

---

## 1. Overview

**ZuZu OS v1.1** is a non-custodial trust infrastructure platform that digitizes ROSCA/Ajo communities.

### What is ROSCA/Ajo?
ROSCA (Rotating Savings and Credit Association) / Ajo (West African variant) are community-based financial groups where members contribute a fixed amount regularly, and each member takes turns receiving the full pool.

### ZuZu's Role
ZuZu does NOT hold, move, or custody money. It:
- **Observes** bank transactions via Plaid
- **Verifies** contributions and distributions
- **Notifies** members of due payments
- **Reconciles** expected vs actual transactions
- **Governs** group decisions via proposals and voting
- **Measures** trust through reputation scores

### Target Users
- ROSCA/Ajo group organizers (Treasurers)
- Group members (Contributors)
- Community leaders

---

## 2. Design Principles

### Core Principles

| Principle | Description | Enforcement |
|-----------|-------------|-------------|
| **Observe money** | Never move money. Read-only access to bank data via Plaid. | Plaid Transfer API excluded. No payment initiation endpoints. |
| **Verify events** | Never custody assets. Match expected vs observed transactions. | Append-only verification_events. No fund pooling. |
| **Build trust** | Never become the treasurer. Measure trust through behavior. | Trust score 0-1000 via Trust Engine (Section 10). No hidden scoring. |

### Operating Principles

| Principle | Description |
|-----------|-------------|
| **Transparency** | All verification events visible to cohort members. No hidden scoring or secret decisions. Participants see what ZuZu sees. |
| **Data minimization** | Access only what Plaid exposes. No scraping, no inference, no profiling beyond explicit trust scoring. |
| **User autonomy** | Users control their data. Export, leave cohorts, delete accounts. No lock-in. |

> **See also**: Compliance (Section 14) defines the hard constraints enforced by these principles.

---

## 3. Technology Stack

### Backend
| Component | Technology | Purpose |
|-----------|------------|---------|
| Framework | Laravel 12 | API, auth, queues, events |
| Auth | Laravel Sanctum | Token-based API auth |
| Database | PostgreSQL 16 | Primary data store |
| Cache/Queue | Redis 7 | Caching, job queues, pub/sub |
| Search | Meilisearch 1.6 | Full-text search for transactions |
| Realtime | Laravel Reverb | WebSocket connections (v2.0) |
| Storage | S3 (compatible) | Object storage for attachments |

### Frontend
| Component | Technology | Purpose |
|-----------|------------|---------|
| Framework | Next.js 15 (App Router) | SSR/SSG PWA |
| Language | TypeScript | Type safety |
| UI | Shadcn | Component library |
| Styling | TailwindCSS | Utility-first CSS |
| State | Zustand | Client-side state |
| Data Fetching | Axios + React Query | API integration |

### Integrations
| Service | Provider | Purpose |
|---------|----------|---------|
| Bank Data | Plaid (sandbox) | Transaction sync, balance monitoring |
| Email | Resend | Transactional email |
| SMS | Twilio | SMS notifications |
| Push | FCM | Mobile push notifications |

### Infrastructure
| Component | Technology | Purpose |
|-----------|------------|---------|
| Containers | Docker Compose | Local development |
| CI/CD | GitHub Actions | Automated testing/deployment |

---

## 4. Architecture

### High-Level Architecture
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

### Domain-Driven Design
Each bounded context is isolated:
- Own models, services, events
- Communicates via events (async) or direct calls (sync, rare)
- Shared kernel: User model, auth, common interfaces

---

## 5. Database Schema

### Key Constraints
- **UUID primary keys** on all tables (not auto-increment)
- **Foreign key relationships** enforced at DB level
- **Soft deletes** on User, Cohort, Membership
- **Timestamps** (created_at, updated_at) on all tables
- **Append-only** on verification_events, transaction_snapshots

### Core Tables

#### users
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| first_name | string | |
| last_name | string | |
| email | string | unique |
| phone | string | nullable |
| email_verified_at | timestamp | nullable |
| password | string | hashed |
| trust_score | integer | default: 500, range: 0-1000 |
| verification_level | enum | unverified, phone_verified, id_verified |
| remember_token | string | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp | nullable, soft delete |

#### cohorts
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| name | string | |
| description | text | nullable |
| creator_id | uuid | FK → users |
| member_limit | integer | default: 20 |
| contribution_amount | decimal(12,2) | |
| frequency | enum | weekly, biweekly, monthly |
| distribution_method | enum | random, auction, bid,轮转 |
| status | enum | pending, active, completed, dissolved |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp | nullable |

#### memberships
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| user_id | uuid | FK → users |
| role | enum | member, treasurer, admin |
| status | enum | pending, active, suspended, left |
| joined_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### constitutions
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| rules | json | array of rules |
| version | integer | default: 1 |
| effective_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### cycles
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| cycle_number | integer | |
| beneficiary_id | uuid | FK → users |
| total_expected | decimal(12,2) | |
| total_received | decimal(12,2) | default: 0 |
| status | enum | upcoming, active, completed, defaulted |
| starts_at | timestamp | |
| ends_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### contribution_schedules
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cycle_id | uuid | FK → cycles |
| member_id | uuid | FK → users |
| amount | decimal(12,2) | |
| due_at | timestamp | |
| status | enum | pending, paid, late, missed |
| paid_at | timestamp | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

#### treasury_accounts
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| user_id | uuid | FK → users |
| institution_id | string | Plaid institution ID |
| institution_name | string | |
| account_id | string | Plaid account ID |
| account_name | string | |
| account_type | string | depository, credit, etc. |
| balance_current | decimal(12,2) | nullable |
| balance_available | decimal(12,2) | nullable |
| access_token | string | encrypted, Plaid token |
| last_synced_at | timestamp | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

#### transaction_snapshots
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| treasury_account_id | uuid | FK → treasury_accounts |
| plaid_transaction_id | string | unique |
| amount | decimal(12,2) | |
| date | date | |
| name | string | |
| category | string | nullable |
| pending | boolean | default: false |
| metadata | json | nullable |
| created_at | timestamp | |

#### verification_events
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| reference_type | string | polymorphic type |
| reference_id | uuid | polymorphic ID |
| event_type | enum | contribution_observed, distribution_observed, contribution_verified, distribution_verified |
| amount | decimal(12,2) | |
| transaction_snapshot_id | uuid | FK → transaction_snapshots, nullable |
| confidence | decimal(3,2) | 0.00-1.00 |
| notes | text | nullable |
| verified_by | uuid | FK → users, nullable |
| verified_at | timestamp | nullable |
| created_at | timestamp | |

#### trust_scores
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| user_id | uuid | FK → users |
| cohort_id | uuid | FK → cohorts |
| score | integer | 0-1000, default: 500 |
| breakdown | json | {on_time: N, late: N, missed: N, ...} |
| last_updated_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### proposals
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| creator_id | uuid | FK → users |
| title | string | |
| description | text | |
| type | enum | rule_change, dispute, general, emergency |
| status | enum | active, passed, failed, withdrawn |
| voting_ends_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### votes
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| proposal_id | uuid | FK → proposals |
| voter_id | uuid | FK → users |
| vote | enum | yes, no, abstain |
| reason | text | nullable |
| created_at | timestamp | |

#### conversations
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| cohort_id | uuid | FK → cohorts |
| name | string | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

#### messages
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| conversation_id | uuid | FK → conversations |
| sender_id | uuid | FK → users |
| body | text | |
| created_at | timestamp | |
| updated_at | timestamp | |

#### conversation_participants
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| conversation_id | uuid | FK → conversations |
| user_id | uuid | FK → users |
| last_read_at | timestamp | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

#### health_metrics
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| metric_type | string | contribution_rate, cycle_completion, etc. |
| entity_type | string | polymorphic |
| entity_id | uuid | polymorphic |
| value | decimal(12,4) | |
| period | string | daily, weekly, monthly |
| recorded_at | timestamp | |
| created_at | timestamp | |

#### fraud_signals
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| signal_type | string | duplicate_transaction, amount_mismatch, etc. |
| severity | enum | low, medium, high, critical |
| entity_type | string | polymorphic |
| entity_id | uuid | polymorphic |
| details | json | |
| resolved_at | timestamp | nullable |
| resolved_by | uuid | FK → users, nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

#### endorsements
| Column | Type | Notes |
|--------|------|-------|
| id | uuid | PK |
| endorser_id | uuid | FK → users |
| endorsee_id | uuid | FK → users |
| cohort_id | uuid | FK → cohorts |
| comment | text | nullable |
| created_at | timestamp | |

**Unique constraint**: (endorser_id, endorsee_id, cohort_id)

---

## 6. Event Architecture

### Core Events (17 total)

| Event | Domain | Trigger | Payload |
|-------|--------|---------|---------|
| MemberJoined | Cohorts | User joins cohort | user_id, cohort_id |
| MemberRemoved | Cohorts | User removed/left | user_id, cohort_id, reason |
| CycleCreated | Cycles | New cycle starts | cycle_id, cohort_id, beneficiary_id |
| ContributionScheduled | Cycles | Schedule created | schedule_id, cycle_id, member_id, amount, due_at |
| ContributionDue | Cycles | Payment due (cron) | schedule_id, member_id, amount |
| TransactionObserved | TreasuryVisibility | Plaid webhook | transaction_id, account_id, amount |
| ContributionMatched | Verification | Transaction matched to schedule | verification_id, schedule_id, transaction_id |
| ContributionVerified | Verification | Treasurer confirms | verification_id, schedule_id |
| DistributionObserved | TreasuryVisibility | Beneficiary payment detected | transaction_id, beneficiary_id, amount |
| DistributionVerified | Verification | Distribution confirmed | verification_id, cycle_id |
| VoteCreated | Governance | Vote cast | vote_id, proposal_id, voter_id |
| VotePassed | Governance | Quorum + majority | proposal_id |
| VoteFailed | Governance | Rejection or timeout | proposal_id |
| ConstitutionUpdated | Constitution | Rule amended | constitution_id, version, changes |
| DisputeOpened | Governance | Member files dispute | dispute_id, proposer_id, reason |
| DisputeResolved | Governance | Dispute decided | dispute_id, resolution, resolved_by |
| TrustScoreUpdated | Reputation | Score changed | user_id, cohort_id, old_score, new_score, reason |

### Event Flow
```
Plaid Webhook → TransactionObserved → ContributionMatched → ContributionVerified → TrustScoreUpdated
```

### Queue Configuration
- **Connection**: Redis
- **Queue names**: `default`, `verifications`, `notifications`, `analytics`
- **Failed jobs**: Stored in `failed_jobs` table, retryable

---

## 7. Bounded Contexts

| Domain | Responsibility | Key Entities | Status |
|--------|---------------|--------------|--------|
| **Identity** | Authentication, profiles, badges | User, Verification, Badge, Device | ✅ Scaffolded |
| **Cohorts** | Group creation, memberships | Cohort, Membership, Role, Invitation | ✅ Scaffolded |
| **Constitution** | Rules, amendments | Constitution, Rule, Amendment, Template | ✅ Scaffolded |
| **Cycles** | Contribution rounds | Cycle, ContributionSchedule, BeneficiaryOrder | ✅ Scaffolded |
| **TreasuryVisibility** | Bank observation | TreasuryAccount, Institution, BankConnection | ✅ Scaffolded |
| **Verification** | Transaction matching | VerificationEvent, TransactionMatch | ✅ Scaffolded |
| **Governance** | Voting, disputes | Vote, Proposal, Dispute, Resolution | ✅ Scaffolded |
| **Reputation** | Trust scores | TrustScore, Badge, Endorsement | ✅ Scaffolded |
| **Messaging** | Chat, notifications | Conversation, Message, Notification | ✅ Scaffolded |
| **Analytics** | Platform health | HealthMetric, Insight, FraudSignal | ✅ Scaffolded |

### Domain Isolation Rules
1. Each domain has its own `Models/`, `Services/`, `Events/` directories
2. Cross-domain communication via events (async) preferred
3. Direct model access across domains avoided (use service interfaces)
4. Shared kernel limited to: User model, auth interfaces, common traits

---

## 8. Frontend Architecture

### Pages
| Route | Page | Auth Required |
|-------|------|---------------|
| `/` | Landing page | No |
| `/login` | Sign in | No |
| `/register` | Create account | No |
| `/dashboard` | Main dashboard | Yes |
| `/cohorts` | List user's cohorts | Yes |
| `/cohorts/create` | Create new cohort | Yes |
| `/cohorts/[id]` | Cohort detail | Yes |
| `/cycles` | List cycles | Yes |
| `/cycles/[id]` | Cycle detail | Yes |
| `/proposals` | List proposals | Yes |
| `/proposals/[id]` | Proposal detail + vote | Yes |
| `/proposals/new` | Create proposal | Yes |
| `/treasury` | Treasury overview | Yes |

### Components
| Component | Purpose |
|-----------|---------|
| `AuthProvider` | Auth context + session management |
| `Sidebar` | Navigation sidebar |
| `DashboardLayout` | Layout with sidebar |
| `CohortCard` | Cohort summary card |
| `CycleTimeline` | Cycle progress visualization |
| `ProposalCard` | Proposal summary with vote buttons |
| `TransactionList` | Bank transaction list |
| `TrustScoreBadge` | Trust score display |

### State Management
- **Auth state**: Zustand store (`useAuth`)
- **Server state**: React Query / SWR
- **Form state**: React Hook Form + Zod validation

### PWA Configuration
- `manifest.json`: App name, theme color, icons
- Service worker: Cache-first for static assets, network-only for API

---

## 9. Notification Engine

### Channels
| Channel | Provider | Use Case |
|---------|----------|----------|
| Email | Resend | Welcome, weekly summary, disputes |
| SMS | Twilio | Contribution reminders, urgent alerts |
| Push | FCM | Real-time updates, payment due |

### Notification Types
| Type | Channel | Trigger |
|------|---------|---------|
| Welcome | Email | User registration |
| ContributionDue | SMS + Push | 24h before due date |
| ContributionReceived | Push | Transaction matched |
| CycleCompleted | Email + Push | All contributions received |
| ProposalCreated | Email | New proposal in cohort |
| VoteReminder | SMS | 24h before vote closes |
| DisputeOpened | Email | Dispute filed against you |
| WeeklySummary | Email | Weekly cohort activity |

### Configuration
```php
// config/services.php
'resend' => ['key' => env('RESEND_API_KEY')],
'twilio' => [
    'account_sid' => env('TWILIO_ACCOUNT_SID'),
    'auth_token' => env('TWILIO_AUTH_TOKEN'),
    'from' => env('TWILIO_FROM'),
],
'fcm' => ['project_id' => env('FCM_PROJECT_ID')],
```

---

## 10. Trust Engine

### Scoring System
- **Range**: 0 - 1000
- **Starting score**: 500
- **Per-cohort**: Each cohort tracks separate trust score

### Score Changes
| Action | Change | Reason |
|--------|--------|--------|
| On-time contribution | +5 | Reliable behavior |
| Cycle completed | +25 | Full cycle participation |
| Endorsement received | +10 | Peer trust |
| Late contribution | -3 | Minor reliability issue |
| Missed contribution | -15 | Significant reliability issue |
| Lost dispute | -20 | Governance violation |

### Score Tiers
| Range | Tier | Implications |
|-------|------|--------------|
| 900-1000 | Excellent | Can be treasurer, auto-approve |
| 700-899 | Good | Full member privileges |
| 500-699 | Average | Standard member |
| 300-499 | Below Average | Restricted, cannot be treasurer |
| 0-299 | Poor | Probation, may be removed |

### Trust Score Service
```php
// App/Domains/Reputation/Scores/TrustScoreService.php
class TrustScoreService
{
    public function recordOnTime(User $user, Cohort $cohort): void;
    public function recordLate(User $user, Cohort $cohort): void;
    public function recordMissed(User $user, Cohort $cohort): void;
    public function recordCycleCompleted(User $user, Cohort $cohort): void;
    public function recordEndorsement(User $endorser, User $endorsee, Cohort $cohort): void;
    public function recordDisputeLoss(User $user, Cohort $cohort): void;
    public function getScore(User $user, Cohort $cohort): int;
    public function getTier(int $score): string;
}
```

---

## 11. API Endpoints

### Authentication
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/register` | Create account | No |
| POST | `/api/login` | Sign in | No |
| POST | `/api/logout` | Sign out | Yes |
| GET | `/api/user` | Get current user | Yes |

### Cohorts
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/cohorts` | List user's cohorts | Yes |
| POST | `/api/cohorts` | Create cohort | Yes |
| GET | `/api/cohorts/{id}` | Get cohort details | Yes |
| PATCH | `/api/cohorts/{id}` | Update cohort | Yes |
| DELETE | `/api/cohorts/{id}` | Delete cohort | Yes |

### Members
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/cohorts/{id}/members` | List members | Yes |
| POST | `/api/cohorts/{id}/members` | Add member | Yes |
| DELETE | `/api/cohorts/{id}/members/{member}` | Remove member | Yes |

### Cycles
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/cycles` | List cycles | Yes |
| POST | `/api/cycles` | Create cycle | Yes |
| GET | `/api/cycles/{id}` | Get cycle details | Yes |
| GET | `/api/cohorts/{id}/cycles` | List cohort cycles | Yes |

### Proposals & Voting
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/proposals` | List proposals | Yes |
| POST | `/api/proposals` | Create proposal | Yes |
| GET | `/api/proposals/{id}` | Get proposal details | Yes |
| POST | `/api/proposals/{id}/vote` | Cast vote | Yes |

### Treasury
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/plaid/link` | Create Plaid link token | Yes |
| POST | `/api/plaid/exchange` | Exchange public token | Yes |
| GET | `/api/treasury/accounts` | List accounts | Yes |
| GET | `/api/treasury/transactions` | List transactions | Yes |

### Verification
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/verifications` | List verification events | Yes |
| GET | `/api/reconciliation/report` | Get reconciliation report | Yes |

### Webhooks
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/webhooks/plaid` | Plaid webhook | Signature |

---

## 12. Project Structure

```
ZuZu/
├── .github/
│   └── workflows/
├── backend/                    # Laravel 12 API
│   ├── app/
│   │   ├── Domains/           # Bounded contexts
│   │   │   ├── Identity/
│   │   │   │   ├── Models/
│   │   │   │   ├── Services/
│   │   │   │   └── Events/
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
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/
│   │   │   │   └── Auth/
│   │   │   └── Requests/
│   │   ├── Models/            # Shared models (User)
│   │   ├── Policies/
│   │   ├── Providers/
│   │   └── Services/
│   ├── config/
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   ├── api.php
│   │   ├── console.php
│   │   └── web.php
│   └── tests/
│       ├── Feature/
│       └── Unit/
├── frontend/                   # Next.js 15 PWA
│   ├── src/
│   │   ├── app/               # App Router pages
│   │   │   ├── (dashboard)/   # Protected routes
│   │   │   ├── login/
│   │   │   └── register/
│   │   ├── components/        # Reusable components
│   │   ├── lib/               # Utilities, API client
│   │   └── types/             # TypeScript types
│   └── public/                # Static assets, PWA manifest
├── docker/                     # Docker configurations
│   ├── php/
│   │   └── Dockerfile
│   └── node/
│       └── Dockerfile
├── docker-compose.yml
├── README.md
└── SDS.md                      # This document
```

---

## 13. Security

### Authentication & Authorization
- **Sanctum tokens** for API auth (mobile/PWA)
- **Policy classes** for resource authorization
- **Role-based access** (member, treasurer, admin)

### Data Protection
- **UUID primary keys**: No sequential IDs exposed
- **Encrypted Plaid tokens**: Access tokens stored encrypted
- **No secrets in code**: All secrets in `.env`
- **Input validation**: Form Request classes on all endpoints
- **Rate limiting**: Configured on auth endpoints

### API Security
- **CORS**: Configured for frontend origin
- **CSRF**: Stateless (token-based auth)
- **Helmet**: Security headers (via middleware)

### Audit Trail
- **Append-only verification events**: Immutable once created
- **Timestamps**: All mutations logged
- **Soft deletes**: Data retained for audit

---

## 14. Compliance

### ZuZu MUST NEVER:
- ❌ Hold funds
- ❌ Initiate transfers
- ❌ Guarantee returns
- ❌ Lend money
- ❌ Pool assets
- ❌ Act as escrow
- ❌ Become fiduciary

### ZuZu ONLY:
- ✅ Observe (bank transactions via Plaid)
- ✅ Verify (match expected vs actual)
- ✅ Notify (reminders, alerts)
- ✅ Reconcile (expected vs observed)
- ✅ Govern (proposals, voting)
- ✅ Measure trust (reputation scores)

### Regulatory Notes
- Plaid integration is sandbox-only in v1.1
- No money transmission (observe-only model)
- User-to-user transfers happen outside ZuZu

---

## 15. Implementation Phases

### Phase 1: Fix Foundations ✅ DONE (2026-06-24)
- [x] Sanctum + Plaid SDK in composer.json
- [x] Plaid config in services.php
- [x] UserFactory fixed for first_name/last_name
- [x] access_token column migration + model update
- [x] CohortPolicy + TreasuryAccountPolicy created
- [x] ReconciliationController reimplemented
- [x] VerificationEvent polymorphic morphTo

### Phase 2: Frontend Scaffold + PWA ✅ DONE (2026-06-25)
- [x] API client (axios + typed interfaces)
- [x] Zustand auth store
- [x] AuthProvider + Sidebar components
- [x] Auth pages (login/register)
- [x] Dashboard layout with sidebar
- [x] 11 pages (dashboard, cohorts, cycles, proposals, treasury)
- [x] PWA manifest + service worker

### Phase 3: Backend Domains, Requests, Tests 🔄 IN PROGRESS
- [x] 3 new domain models (Messaging, Analytics, Reputation)
- [x] 3 new migrations
- [x] 8 Form Request classes
- [x] Controllers updated to use Form Requests
- [x] 3 factories (Cohort, Cycle, Proposal)
- [x] 6 test files (~25 test cases)
- [ ] Docker build verification
- [ ] Migration execution
- [ ] Test execution

### Phase 4: Integration & Polish (Next)
- [ ] Plaid sandbox end-to-end testing
- [ ] Notification engine implementation
- [ ] Trust score engine implementation
- [ ] Event bus (Redis queues + event classes)
- [ ] Meilisearch index for transactions
- [ ] Frontend API integration
- [ ] Laravel Reverb for WebSocket realtime

### Phase 5: Quality Assurance (Final)
- [ ] Backend verification (migrations, tests, routes)
- [ ] Frontend verification (build, lint, type-check)
- [ ] Docker verification (all services start)
- [ ] Integration verification (full flow)
- [ ] Security audit
- [ ] Documentation

---

## 16. Future Scope (v2.0+)

### Deferred Domains
- **AI Moderator**: Automated dispute resolution, sentiment analysis
- **Marketplace**: Service provider directory, escrow-free transactions
- **Reputation Passport**: Cross-cohort reputation portability
- **Insurance**: Micro-insurance products for members
- **Trust Graph**: Network visualization, social trust analysis

### Technical Enhancements
- **Real-time features**: Laravel Reverb WebSockets
- **Mobile apps**: React Native / Flutter
- **Multi-language**: i18n support
- **Advanced analytics**: ML-powered fraud detection
- **Open API**: Public API for third-party integrations

---

## Appendix A: Environment Variables

```env
# Database
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=zuzu
DB_USERNAME=zuzu
DB_PASSWORD=secret

# Redis
REDIS_HOST=redis
REDIS_PORT=6379
CACHE_STORE=redis
QUEUE_CONNECTION=redis

# Plaid
PLAID_CLIENT_ID=
PLAID_SECRET=
PLAID_ENV=sandbox

# Notifications
RESEND_API_KEY=
TWILIO_ACCOUNT_SID=
TWILIO_AUTH_TOKEN=
TWILIO_FROM=
FCM_PROJECT_ID=

# Meilisearch
MEILISEARCH_HOST=http://meilisearch:7700
MEILISEARCH_KEY=masterKey

# Reverb (WebSocket)
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_APP_ID=

# S3 Storage
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=
```

---

## Appendix B: Docker Services

| Service | Image | Port | Purpose |
|---------|-------|------|---------|
| postgres | postgres:16 | 5432 | Primary database |
| redis | redis:7-alpine | 6379 | Cache, queue, pub/sub |
| meilisearch | getmeili/meilisearch:v1.6 | 7700 | Full-text search |
| mailpit | axllent/mailpit | 8025 | Email testing |
| backend | php:8.3-fpm | 8000 | Laravel API |
| frontend | node:20-alpine | 3000 | Next.js PWA |

---

## Appendix C: Core Events Reference

```php
// App/Events/
MemberJoined
MemberRemoved
CycleCreated
ContributionScheduled
ContributionDue
TransactionObserved
ContributionMatched
ContributionVerified
DistributionObserved
DistributionVerified
VoteCreated
VotePassed
VoteFailed
ConstitutionUpdated
DisputeOpened
DisputeResolved
TrustScoreUpdated
```

---

**Document Status**: Reconstructed from project memory (2026-06-25)
**Source**: MEMORY.md, MEMORY-zuzu-gsaf-completed.md, session checkpoints, initialization plan
**Next Review**: After Phase 3 completion
