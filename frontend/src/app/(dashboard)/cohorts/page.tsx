"use client";

import { useEffect, useState } from "react";
import api, { type Cohort } from "@/lib/api";
import Link from "next/link";

export default function CohortsPage() {
  const [cohorts, setCohorts] = useState<Cohort[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get("/cohorts")
      .then((res) => setCohorts(res.data))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h1 className="text-2xl font-bold">Cohorts</h1>
        <Link
          href="/cohorts/new"
          className="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-sm font-medium transition-colors"
        >
          + New Cohort
        </Link>
      </div>

      {loading ? (
        <div className="text-zinc-500">Loading...</div>
      ) : cohorts.length === 0 ? (
        <div className="p-12 text-center bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-zinc-400">No cohorts yet.</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {cohorts.map((cohort) => (
            <Link
              key={cohort.id}
              href={`/cohorts/${cohort.id}`}
              className="block p-5 bg-zinc-900 rounded-xl border border-zinc-800 hover:border-zinc-700 transition-colors"
            >
              <div className="flex items-start justify-between">
                <div>
                  <h3 className="font-semibold text-lg">{cohort.name}</h3>
                  {cohort.description && (
                    <p className="text-sm text-zinc-400 mt-1 line-clamp-2">{cohort.description}</p>
                  )}
                </div>
                <span
                  className={`px-2 py-1 text-xs rounded-full shrink-0 ml-4 ${
                    cohort.status === "active"
                      ? "bg-emerald-500/10 text-emerald-400"
                      : "bg-zinc-700 text-zinc-400"
                  }`}
                >
                  {cohort.status}
                </span>
              </div>
              <div className="mt-3 flex gap-4 text-sm text-zinc-400">
                <span>{cohort.memberships?.length ?? 0}/{cohort.member_limit} members</span>
                <span>{cohort.contribution_amount} {cohort.frequency}</span>
                <span className="capitalize">{cohort.distribution_method}</span>
              </div>
            </Link>
          ))}
        </div>
      )}
    </div>
  );
}
