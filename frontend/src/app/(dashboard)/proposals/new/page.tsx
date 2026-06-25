"use client";

import { useState, useEffect } from "react";
import { useRouter } from "next/navigation";
import api, { type Cohort } from "@/lib/api";
import Link from "next/link";

export default function NewProposalPage() {
  const router = useRouter();
  const [cohorts, setCohorts] = useState<Cohort[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [form, setForm] = useState({
    cohort_id: "",
    title: "",
    description: "",
    type: "general",
    voting_ends_at: "",
  });

  useEffect(() => {
    api.get("/cohorts").then((res) => setCohorts(res.data));
  }, []);

  const update = (field: string) => (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) =>
    setForm((f) => ({ ...f, [field]: e.target.value }));

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setLoading(true);
    try {
      const { data } = await api.post("/proposals", form);
      router.push(`/proposals/${data.id}`);
    } catch (err: any) {
      const errors = err.response?.data?.errors;
      setError(errors ? Object.values(errors).flat().join(". ") : err.response?.data?.message ?? "Failed to create proposal");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-xl">
      <Link href="/proposals" className="text-sm text-zinc-400 hover:text-white mb-2 inline-block">
        &larr; Proposals
      </Link>
      <h1 className="text-2xl font-bold mb-6">New Proposal</h1>

      <form onSubmit={handleSubmit} className="space-y-4 bg-zinc-900 p-6 rounded-xl border border-zinc-800">
        {error && (
          <div className="p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">{error}</div>
        )}

        <div>
          <label className="block text-sm font-medium text-zinc-400 mb-1">Cohort</label>
          <select required value={form.cohort_id} onChange={update("cohort_id")} className="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Select a cohort</option>
            {cohorts.map((c) => (
              <option key={c.id} value={c.id}>{c.name}</option>
            ))}
          </select>
        </div>

        <div>
          <label className="block text-sm font-medium text-zinc-400 mb-1">Title</label>
          <input required value={form.title} onChange={update("title")} className="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" />
        </div>

        <div>
          <label className="block text-sm font-medium text-zinc-400 mb-1">Description</label>
          <textarea required value={form.description} onChange={update("description")} rows={4} className="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-none" />
        </div>

        <div className="grid grid-cols-2 gap-4">
          <div>
            <label className="block text-sm font-medium text-zinc-400 mb-1">Type</label>
            <select value={form.type} onChange={update("type")} className="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
              <option value="general">General</option>
              <option value="rule_change">Rule Change</option>
              <option value="dispute">Dispute</option>
            </select>
          </div>
          <div>
            <label className="block text-sm font-medium text-zinc-400 mb-1">Voting ends</label>
            <input type="datetime-local" required value={form.voting_ends_at} onChange={update("voting_ends_at")} className="w-full px-4 py-3 bg-zinc-950 border border-zinc-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" />
          </div>
        </div>

        <button type="submit" disabled={loading} className="w-full py-3 bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 rounded-lg font-medium transition-colors">
          {loading ? "Creating..." : "Create Proposal"}
        </button>
      </form>
    </div>
  );
}
