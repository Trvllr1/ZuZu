import axios from "axios";

const api = axios.create({
  baseURL: process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000/api",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

api.interceptors.request.use((config) => {
  if (typeof window !== "undefined") {
    const token = localStorage.getItem("zuzu_token");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401 && typeof window !== "undefined") {
      localStorage.removeItem("zuzu_token");
      localStorage.removeItem("zuzu_user");
      window.location.href = "/login";
    }
    return Promise.reject(error);
  }
);

export default api;

export interface User {
  id: string;
  first_name: string;
  last_name: string;
  email: string;
  phone: string | null;
  avatar_url: string | null;
  trust_score: number;
  verification_level: string;
  full_name: string;
}

export interface Cohort {
  id: string;
  name: string;
  description: string | null;
  member_limit: number;
  contribution_amount: string;
  frequency: "weekly" | "biweekly" | "monthly";
  distribution_method: "sequential" | "random" | "lottery";
  treasurer_id: string;
  status: string;
  memberships?: Membership[];
  constitution?: Constitution;
  cycles?: Cycle[];
  created_at: string;
  updated_at: string;
}

export interface Membership {
  id: string;
  cohort_id: string;
  user_id: string;
  role: string;
  joined_at: string;
  user?: User;
}

export interface Constitution {
  id: string;
  cohort_id: string;
  version: number;
  voting_threshold: number;
  grace_period_days: number;
  late_fee: string;
  strike_limit: number;
}

export interface Cycle {
  id: string;
  cohort_id: string;
  sequence: number;
  beneficiary_id: string;
  amount: string;
  starts_at: string;
  ends_at: string;
  status: string;
  beneficiary?: User;
  contributionSchedules?: ContributionSchedule[];
  cohort?: Cohort;
  created_at: string;
}

export interface ContributionSchedule {
  id: string;
  cycle_id: string;
  member_id: string;
  amount: string;
  due_date: string;
  status: string;
  member?: User;
}

export interface Proposal {
  id: string;
  cohort_id: string;
  proposer_id: string;
  title: string;
  description: string;
  type: string;
  options: string[] | null;
  status: string;
  voting_ends_at: string;
  cohort?: Cohort;
  proposer?: User;
  votes?: Vote[];
  created_at: string;
}

export interface Vote {
  id: string;
  proposal_id: string;
  member_id: string;
  vote: "yes" | "no" | "abstain";
  reason: string | null;
  member?: User;
}

export interface TreasuryAccount {
  id: string;
  cohort_id: string;
  institution_name: string;
  masked_account: string;
  plaid_item_id: string;
  status: string;
  transactions?: TransactionSnapshot[];
}

export interface TransactionSnapshot {
  id: string;
  treasury_account_id: string;
  external_id: string;
  amount: string;
  description: string;
  occurred_at: string;
}

export interface ReconciliationReport {
  cycle_id: string;
  cohort_id: string;
  summary: {
    total_expected: string;
    total_matched: string;
    match_rate: number;
    members_expected: number;
    members_matched: number;
  };
  details: ReconciliationDetail[];
}

export interface ReconciliationDetail {
  member_id: string;
  member_name: string;
  expected_amount: string;
  due_date: string;
  schedule_status: string;
  matched: boolean;
  matched_transaction: {
    id: string;
    amount: string;
    description: string;
    occurred_at: string;
  } | null;
}
