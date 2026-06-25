"use client";

import { useEffect, useState } from "react";
import { useParams } from "next/navigation";
import api, { type Cycle } from "@/lib/api";
import Link from "next/link";

export default function CycleDetailPage() {
  const params = useParams();
  const [cycle, setCycle] = useState<Cycle | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get(`/cycles/${params.id}`)
      .then((res) => setCycle(res.data))
      .finally(() => setLoading(false));
  }, [params.id]);

  if (loading) return <div className="text-zinc-500">Loading...</div>;
  if (!cycle) return <div className="text-zinc-400">Cycle not found.</div>;

  const schedules = cycle.contributionSchedules ?? [];

  return (
    <div className="space-y-8">
      <div>
        <Link href="/cycles" className="text-sm text-zinc-400 hover:text-white mb-2 inline-block">
          &larr; Cycles
        </Link>
        <h1 className="text-2xl font-bold">Cycle #{cycle.sequence}</h1>
        {cycle.cohort && (
          <p className="text-zinc-400 mt-1">
            <Link href={`/cohorts/${cycle.cohort.id}`} className="hover:text-white">
              {cycle.cohort.name}
            </Link>
          </p>
        )}
      </div>

      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Amount</p>
          <p className="text-2xl font-bold mt-1">{cycle.amount}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Beneficiary</p>
          <p className="text-lg font-bold mt-1">{cycle.beneficiary?.full_name ?? "—"}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">Start</p>
          <p className="text-lg font-bold mt-1">{new Date(cycle.starts_at).toLocaleDateString()}</p>
        </div>
        <div className="p-4 bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-xs text-zinc-500 uppercase">End</p>
          <p className="text-lg font-bold mt-1">{new Date(cycle.ends_at).toLocaleDateString()}</p>
        </div>
      </div>

      <div>
        <h2 className="text-lg font-semibold mb-4">Contribution Schedule</h2>
        <div className="bg-zinc-900 rounded-xl border border-zinc-800 overflow-hidden">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-zinc-800 text-zinc-400">
                <th className="text-left px-4 py-3 font-medium">Member</th>
                <th className="text-left px-4 py-3 font-medium">Amount</th>
                <th className="text-left px-4 py-3 font-medium">Due</th>
                <th className="text-left px-4 py-3 font-medium">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-zinc-800">
              {schedules.map((s) => (
                <tr key={s.id}>
                  <td className="px-4 py-3">{s.member?.full_name ?? `${s.member?.first_name} ${s.member?.last_name}`}</td>
                  <td className="px-4 py-3">{s.amount}</td>
                  <td className="px-4 py-3">{new Date(s.due_date).toLocaleDateString()}</td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-1 text-xs rounded-full ${
                      s.status === "paid" ? "bg-emerald-500/10 text-emerald-400" : "bg-zinc-700 text-zinc-400"
                    }`}>
                      {s.status}
                    </span>
                  </td>
                </tr>
              ))}
              {schedules.length === 0 && (
                <tr>
                  <td colSpan={4} className="px-4 py-6 text-center text-zinc-500">No schedules</td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
