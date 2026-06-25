"use client";

import { useEffect, useState } from "react";
import api, { type TreasuryAccount } from "@/lib/api";

export default function TreasuryPage() {
  const [accounts, setAccounts] = useState<TreasuryAccount[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api
      .get("/treasury/accounts")
      .then((res) => setAccounts(res.data))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Treasury</h1>

      {loading ? (
        <div className="text-zinc-500">Loading...</div>
      ) : accounts.length === 0 ? (
        <div className="p-12 text-center bg-zinc-900 rounded-xl border border-zinc-800">
          <p className="text-zinc-400">No treasury accounts linked yet.</p>
          <p className="text-sm text-zinc-500 mt-2">Connect a bank account from your cohort settings.</p>
        </div>
      ) : (
        <div className="space-y-4">
          {accounts.map((account) => (
            <div key={account.id} className="p-5 bg-zinc-900 rounded-xl border border-zinc-800">
              <div className="flex items-center justify-between mb-4">
                <div>
                  <h3 className="font-semibold">{account.institution_name}</h3>
                  <p className="text-sm text-zinc-400">{account.masked_account}</p>
                </div>
                <span
                  className={`px-2 py-1 text-xs rounded-full ${
                    account.status === "active"
                      ? "bg-emerald-500/10 text-emerald-400"
                      : "bg-zinc-700 text-zinc-400"
                  }`}
                >
                  {account.status}
                </span>
              </div>

              {account.transactions && account.transactions.length > 0 && (
                <div className="border-t border-zinc-800 pt-4">
                  <p className="text-xs text-zinc-500 uppercase mb-2">Recent Transactions</p>
                  <div className="space-y-2">
                    {account.transactions.slice(0, 5).map((tx) => (
                      <div key={tx.id} className="flex items-center justify-between text-sm">
                        <div>
                          <p>{tx.description}</p>
                          <p className="text-xs text-zinc-500">{new Date(tx.occurred_at).toLocaleDateString()}</p>
                        </div>
                        <span className={`font-medium ${Number(tx.amount) >= 0 ? "text-emerald-400" : "text-red-400"}`}>
                          {Number(tx.amount) >= 0 ? "+" : ""}{tx.amount}
                        </span>
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          ))}
        </div>
      )}
    </div>
  );
}
