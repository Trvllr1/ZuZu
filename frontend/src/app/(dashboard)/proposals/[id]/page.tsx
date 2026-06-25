"use client";

import { useEffect, useState } from "react";
import { useParams, useRouter } from "next/navigation";
import api, { type Proposal } from "@/lib/api";
import { useAuth } from "@/lib/auth";
import Link from "next/link";

export default function ProposalDetailPage() {
  const params = useParams();
  const router = useRouter();
  const { user } = useAuth();
  const [proposal, setProposal] = useState<Proposal | null>(null);
  const [loading, setLoading] = useState(true);
  const [voteValue, setVoteValue] = useState<"yes" | "no" | "abstain">("yes");
  const [voting, setVoting] = useState(false);

  useEffect(() => {
    api
      .get(`/proposals/${params.id}`)
      .then((res) => setProposal(res.data))
      .finally(() => setLoading(false));
  }, [params.id]);

  const handleVote = async () => {
    if (!proposal) return;
    setVoting(true);
    try {
      await api.post(`/proposals/${proposal.id}/vote`, { vote: voteValue });
      const { data } = await api.get(`/proposals/${proposal.id}`);
      setProposal(data);
    } catch (err: any) {
      alert(err.response?.data?.message ?? "Failed to vote");
    } finally {
      setVoting(false);
    }
  };

  if (loading) return <div className="text-zinc-500">Loading...</div>;
  if (!proposal) return <div className="text-zinc-400">Proposal not found.</div>;

  const hasVoted = proposal.votes?.some((v) => v.member_id === user?.id);
  const yesCount = proposal.votes?.filter((v) => v.vote === "yes").length ?? 0;
  const noCount = proposal.votes?.filter((v) => v.vote === "no").length ?? 0;
  const totalVotes = proposal.votes?.length ?? 0;

  return (
    <div className="space-y-8 max-w-2xl">
      <div>
        <Link href="/proposals" className="text-sm text-zinc-400 hover:text-white mb-2 inline-block">
          &larr; Proposals
        </Link>
        <div className="flex items-start justify-between">
          <div>
            <h1 className="text-2xl font-bold">{proposal.title}</h1>
            <div className="flex gap-3 mt-2 text-sm text-zinc-400">
              <span className="capitalize">{proposal.type}</span>
              {proposal.cohort && <span>{proposal.cohort.name}</span>}
              <span>by {proposal.proposer?.full_name ?? `${proposal.proposer?.first_name} ${proposal.proposer?.last_name}`}</span>
            </div>
          </div>
          <span
            className={`px-3 py-1 text-sm rounded-full ${
              proposal.status === "active"
                ? "bg-emerald-500/10 text-emerald-400"
                : proposal.status === "passed"
                  ? "bg-blue-500/10 text-blue-400"
                  : "bg-zinc-700 text-zinc-400"
            }`}
          >
            {proposal.status}
          </span>
        </div>
      </div>

      <div className="p-5 bg-zinc-900 rounded-xl border border-zinc-800">
        <p className="text-zinc-300 whitespace-pre-wrap">{proposal.description}</p>
      </div>

      <div className="p-5 bg-zinc-900 rounded-xl border border-zinc-800">
        <h2 className="font-semibold mb-3">Voting</h2>
        <div className="flex gap-6 text-sm mb-4">
          <span className="text-emerald-400">Yes: {yesCount}</span>
          <span className="text-red-400">No: {noCount}</span>
          <span className="text-zinc-400">Total: {totalVotes}</span>
        </div>
        <p className="text-xs text-zinc-500 mb-4">
          Voting ends: {new Date(proposal.voting_ends_at).toLocaleString()}
        </p>

        {proposal.status === "active" && !hasVoted && (
          <div className="flex gap-3 items-center">
            {(["yes", "no", "abstain"] as const).map((v) => (
              <button
                key={v}
                onClick={() => setVoteValue(v)}
                className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors capitalize ${
                  voteValue === v
                    ? v === "yes"
                      ? "bg-emerald-600 text-white"
                      : v === "no"
                        ? "bg-red-600 text-white"
                        : "bg-zinc-600 text-white"
                    : "bg-zinc-800 text-zinc-400 hover:bg-zinc-700"
                }`}
              >
                {v}
              </button>
            ))}
            <button
              onClick={handleVote}
              disabled={voting}
              className="px-6 py-2 bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 rounded-lg text-sm font-medium transition-colors"
            >
              {voting ? "Voting..." : "Submit Vote"}
            </button>
          </div>
        )}

        {hasVoted && (
          <p className="text-sm text-zinc-400">You have already voted on this proposal.</p>
        )}
      </div>

      {proposal.votes && proposal.votes.length > 0 && (
        <div>
          <h2 className="font-semibold mb-3">Votes</h2>
          <div className="space-y-2">
            {proposal.votes.map((v) => (
              <div key={v.id} className="flex items-center gap-3 p-3 bg-zinc-900 rounded-lg border border-zinc-800">
                <div className="w-7 h-7 rounded-full bg-zinc-700 flex items-center justify-center text-xs font-bold">
                  {v.member?.first_name?.[0]}{v.member?.last_name?.[0]}
                </div>
                <span className="text-sm flex-1">{v.member?.full_name ?? `${v.member?.first_name} ${v.member?.last_name}`}</span>
                <span className={`text-sm font-medium capitalize ${
                  v.vote === "yes" ? "text-emerald-400" : v.vote === "no" ? "text-red-400" : "text-zinc-400"
                }`}>
                  {v.vote}
                </span>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}
