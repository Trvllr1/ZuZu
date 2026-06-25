"use client";

import { useEffect, useState } from "react";
import api, { type Cohort } from "@/lib/api";
import { useAuth } from "@/lib/auth";
import Link from "next/link";

export default function DashboardPage() {
  const { user } = useAuth();
  const [cohorts, setCohorts] = useState<Cohort[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get("/cohorts")
      .then((res) => setCohorts(res.data))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="space-y-8">
      <div>
        <h1 className="text-2xl font-bold">
          Welcome back, {user?.first_name}
        </h1>
        <p className="text-zinc-400 mt-1">
          Trust score: <span className="text-emerald-400 font-medium">{user?.trust_score}</span>
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="p-6 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-sm text-zinc-400">My Cohorts</p>
          <p className="text-3xl font-bold mt-2">{loading ? "..." : cohorts.length}</p>
        </div>
        <div className="p-6 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-sm text-zinc-400">Verification Level</p>
          <p className="text-3xl font-bold mt-2 capitalize">{user?.verification_level ?? "None"}</p>
        </div>
        <div className="p-6 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-sm text-zinc-400">Active Cycles</p>
          <p className="text-3xl font-bold mt-2">
            {loading
              ? "..."
              : cohorts.reduce((acc, c) => acc + (c.cycles?.length ?? 0), 0)}
          </p>
        </div>
      </div>

      <div>
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-lg font-semibold">My Cohorts</h2>
          <Link
            href="/cohorts/new"
            className="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-sm font-medium transition-colors"
          >
            + New Cohort
          </Link>
        </div>

        {loading ? (
          <div className="text-zinc-500 text-sm">Loading...</div>
        ) : cohorts.length === 0 ? (
          <div className="p-8 text-center bg-zinc-900 rounded-xl border border-zinc-800">
            <p className="text-zinc-400">You haven&apos;t joined any cohorts yet.</p>
            <Link
              href="/cohorts/new"
              className="inline-block mt-4 text-emerald-400 hover:text-emerald-300 text-sm font-medium"
            >
              Create your first cohort
            </Link>
          </div>
        ) : (
          <div className="space-y-3">
            {cohorts.map((cohort) => (
              <Link
                key={cohort.id}
                href={`/cohorts/${cohort.id}`}
                className="block p-4 bg-zinc-900 rounded-xl border border-zinc-800 hover:border-zinc-700 transition-colors"
              >
                <div className="flex items-center justify-between">
                  <div>
                    <h3 className="font-medium">{cohort.name}</h3>
                    <p className="text-sm text-zinc-400 mt-1">
                      {cohort.memberships?.length ?? 0}/{cohort.member_limit} members
                      {" · "}
                      {cohort.contribution_amount} {cohort.frequency}
                    </p>
                  </div>
                  <span
                    className={`px-2 py-1 text-xs rounded-full ${
                      cohort.status === "active"
                        ? "bg-emerald-500/10 text-emerald-400"
                        : "bg-zinc-700 text-zinc-400"
                    }`}
                  >
                    {cohort.status}
                  </span>
                </div>
              </Link>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
