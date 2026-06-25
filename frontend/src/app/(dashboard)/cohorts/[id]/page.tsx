"use client";

import { useEffect, useState } from "react";
import { useParams } from "next/navigation";
import api, { type Cohort } from "@/lib/api";
import Link from "next/link";

export default function CohortDetailPage() {
  const params = useParams();
  const [cohort, setCohort] = useState<Cohort | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get(`/cohorts/${params.id}`)
      .then((res) => setCohort(res.data))
      .finally(() => setLoading(false));
  }, [params.id]);

  if (loading) {
    return <div className="text-zinc-500">Loading...</div>;
  }

  if (!cohort) {
    return <div className="text-zinc-400">Cohort not found.</div>;
  }

  return (
    <div className="space-y-8">
      <div>
        <Link href="/cohorts" className="text-sm text-zinc-400 hover:text-white mb-2 inline-block">
          &larr; Cohorts
        </Link>
        <div className="flex items-start justify-between">
          <div>
            <h1 className="text-2xl font-bold">{cohort.name}</h1>
            {cohort.description && (
              <p className="text-zinc-400 mt-1">{cohort.description}</p>
            )}
          </div>
          <span
            className={`px-3 py-1 text-sm rounded-full ${
              cohort.status === "active"
                ? "bg-emerald-500/10 text-emerald-400"
                : "bg-zinc-700 text-zinc-400"
            }`}
          >
            {cohort.status}
          </span>
        </div>
      </div>

      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Members</p>
          <p className="text-2xl font-bold mt-1">{cohort.memberships?.length ?? 0}/{cohort.member_limit}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Contribution</p>
          <p className="text-2xl font-bold mt-1">{cohort.contribution_amount}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Frequency</p>
          <p className="text-2xl font-bold mt-1 capitalize">{cohort.frequency}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Distribution</p>
          <p className="text-2xl font-bold mt-1 capitalize">{cohort.distribution_method}</p>
        </div>
      </div>

      <div>
        <h2 className="text-lg font-semibold mb-4">Members</h2>
        <div className="bg-zinc-900 rounded-xl border border-zinc-800 divide-y divide-zinc-800">
          {cohort.memberships?.map((m) => (
            <div key={m.id} className="flex items-center gap-3 px-4 py-3">
              <div className="w-8 h-8 rounded-full bg-zinc-700 flex items-center justify-center text-sm font-bold">
                {m.user?.first_name?.[0]}{m.user?.last_name?.[0]}
              </div>
              <div className="flex-1">
                <p className="text-sm font-medium">{m.user?.full_name ?? `${m.user?.first_name} ${m.user?.last_name}`}</p>
                <p className="text-xs text-zinc-500">{m.user?.email}</p>
              </div>
              <span className={`px-2 py-1 text-xs rounded-full ${
                m.role === "treasurer" ? "bg-amber-500/10 text-amber-400" : "bg-zinc-700 text-zinc-400"
              }`}>
                {m.role}
              </span>
            </div>
          )) ?? (
            <div className="px-4 py-6 text-center text-zinc-500 text-sm">No members</div>
          )}
        </div>
      </div>

      {cohort.cycles && cohort.cycles.length > 0 && (
        <div>
          <h2 className="text-lg font-semibold mb-4">Cycles</h2>
          <div className="space-y-3">
            {cohort.cycles.map((cycle) => (
              <Link
                key={cycle.id}
                href={`/cycles/${cycle.id}`}
                className="block p-4 bg-zinc-900 rounded-xl border border-zinc-800 hover:border-zinc-700 transition-colors"
              >
                <div className="flex items-center justify-between">
                  <div>
                    <p className="font-medium">Cycle #{cycle.sequence}</p>
                    <p className="text-sm text-zinc-400 mt-1">
                      {cycle.amount} · {new Date(cycle.starts_at).toLocaleDateString()} - {new Date(cycle.ends_at).toLocaleDateString()}
                    </p>
                  </div>
                  <span className={`px-2 py-1 text-xs rounded-full ${
                    cycle.status === "active" ? "bg-emerald-500/10 text-emerald-400" : "bg-zinc-700 text-zinc-400"
                  }`}>
                    {cycle.status}
                  </span>
                </div>
              </Link>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}
