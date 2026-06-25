"use client";

import { useEffect, useState } from "react";
import api, { type Proposal } from "@/lib/api";
import Link from "next/link";

export default function ProposalsPage() {
  const [proposals, setProposals] = useState<Proposal[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get("/proposals")
      .then((res) => setProposals(res.data))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h1 className="text-2xl font-bold">Proposals</h1>
        <Link
          href="/proposals/new"
          className="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-sm font-medium transition-colors"
        >
          + New Proposal
        </Link>
      </div>

      {loading ? (
        <div className="text-zinc-500">Loading...</div>
      ) : proposals.length === 0 ? (
        <div className="p-12 text-center bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-zinc-400">No proposals yet.</p>
        </div>
      ) : (
        <div className="space-y-3">
          {proposals.map((p) => (
            <Link
              key={p.id}
              href={`/proposals/${p.id}`}
              className="block p-5 bg-zinc-900 rounded-xl border border-zinc-800 hover:border-zinc-700 transition-colors"
            >
              <div className="flex items-start justify-between">
                <div className="flex-1">
                  <h3 className="font-semibold">{p.title}</h3>
                  <p className="text-sm text-zinc-400 mt-1 line-clamp-2">{p.description}</p>
                  <div className="flex gap-4 mt-2 text-xs text-zinc-500">
                    <span className="capitalize">{p.type}</span>
                    {p.cohort && <span>{p.cohort.name}</span>}
                    <span>{p.votes?.length ?? 0} votes</span>
                    <span>Ends {new Date(p.voting_ends_at).toLocaleDateString()}</span>
                  </div>
                </div>
                <span
                  className={`px-2 py-1 text-xs rounded-full shrink-0 ml-4 ${
                    p.status === "active"
                      ? "bg-emerald-500/10 text-emerald-400"
                      : p.status === "passed"
                        ? "bg-blue-500/10 text-blue-400"
                        : "bg-zinc-700 text-zinc-400"
                  }`}
                >
                  {p.status}
                </span>
              </div>
            </Link>
          ))}
        </div>
      )}
    </div>
  );
}
