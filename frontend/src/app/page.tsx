"use client";

import Link from "next/link";
import { useEffect } from "react";
import { useRouter } from "next/navigation";
import { useAuth } from "@/lib/auth";

export default function Home() {
  const { user, isLoading } = useAuth();
  const router = useRouter();

  useEffect(() => {
    if (!isLoading && user) {
      router.replace("/dashboard");
    }
  }, [user, isLoading, router]);

  if (isLoading) {
    return (
      <div className="flex min-h-screen items-center justify-center">
        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600" />
      </div>
    );
  }

  return (
    <div className="flex min-h-screen bg-zinc-950 text-white">
      <div className="flex flex-col justify-center flex-1 px-8 max-w-2xl mx-auto">
        <h1 className="text-5xl font-bold tracking-tight mb-4">
          ZuZu<span className="text-emerald-400">.</span>
        </h1>
        <p className="text-lg text-zinc-400 mb-2">
          Non-custodial trust infrastructure that digitizes ROSCA/Ajo communities.
        </p>
        <p className="text-sm text-zinc-500 mb-8 italic">
          Observe Money. Never Touch Money.
        </p>
        <div className="flex gap-4">
          <Link
            href="/login"
            className="px-6 py-3 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-medium transition-colors"
          >
            Sign in
          </Link>
          <Link
            href="/register"
            className="px-6 py-3 border border-zinc-700 hover:border-zinc-500 rounded-lg font-medium transition-colors"
          >
            Create account
          </Link>
        </div>
      </div>
    </div>
  );
}
