"use client";

import { useEffect } from "react";
import { useAuth } from "@/lib/auth";

export default function AuthProvider({ children }: { children: React.ReactNode }) {
  const loadUser = useAuth((s) => s.loadUser);

  useEffect(() => {
    loadUser();
  }, [loadUser]);

  return <>{children}</>;
}
