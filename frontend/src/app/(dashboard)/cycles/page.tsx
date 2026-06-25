"use client";

import { useEffect, useState } from "react";
import api, { type Cycle } from "@/lib/api";
import Link from "next/link";

export default function CyclesPage() {
  const [cycles, setCycles] = useState<Cycle[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get("/cycles")
      .then((res) => setCycles(res.data))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Cycles</h1>

      {loading ? (
        <div className="text-zinc-500">Loading...</div>
      ) : cycles.length === 0 ? (
        <div className="p-12 text-center bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-zinc-400">No cycles yet. Create a cohort and start a cycle.</p>
        </div>
      ) : (
        <div className="space-y-3">
          {cycles.map((cycle) => (
            <Link
              key={cycle.id}
              href={`/cycles/${cycle.id}`}
              className="block p-5 bg-zinc-900 rounded-xl border border-zinc-800 hover:border-zinc-700 transition-colors"
            >
              <div className="flex items-center justify-between">
                <div>
                  <h3 className="font-semibold">
                    Cycle #{cycle.sequence}
                    {cycle.cohort && <span className="text-zinc-500 font-normal"> · {cycle.cohort.name}</span>}
                  </h3>
                  <p className="text-sm text-zinc-400 mt-1">
                    {cycle.amount} · {new Date(cycle.starts_at).toLocaleDateString()} - {new Date(cycle.ends_at).toLocaleDateString()}
                  </p>
                </div>
                <span
                  className={`px-2 py-1 text-xs rounded-full ${
                    cycle.status === "active"
                      ? "bg-emerald-500/10 text-emerald-400"
                      : cycle.status === "completed"
                        ? "bg-blue-500/10 text-blue-400"
                        : "bg-zinc-700 text-zinc-400"
                  }`}
                >
                  {cycle.status}
                </span>
              </div>
            </Link>
          ))}
        </div>
      )}
    </div>
  );
}
