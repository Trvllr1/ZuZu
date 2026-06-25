import { create } from "zustand";
import api, { type User } from "./api";

interface AuthState {
  user: User | null;
  token: string | null;
  isLoading: boolean;
  login: (email: string, password: string) => Promise<void>;
  register: (data: {
    first_name: string;
    last_name: string;
    email: string;
    phone?: string;
    password: string;
    password_confirmation: string;
  }) => Promise<void>;
  logout: () => Promise<void>;
  loadUser: () => void;
}

export const useAuth = create<AuthState>((set) => ({
  user: null,
  token: null,
  isLoading: true,

  login: async (email, password) => {
    const { data } = await api.post("/login", { email, password });
    localStorage.setItem("zuzu_token", data.token);
    localStorage.setItem("zuzu_user", JSON.stringify(data.user));
    set({ user: data.user, token: data.token });
  },

  register: async (formData) => {
    const { data } = await api.post("/register", formData);
    localStorage.setItem("zuzu_token", data.token);
    localStorage.setItem("zuzu_user", JSON.stringify(data.user));
    set({ user: data.user, token: data.token });
  },

  logout: async () => {
    try {
      await api.post("/logout");
    } catch {
      // ignore
    }
    localStorage.removeItem("zuzu_token");
    localStorage.removeItem("zuzu_user");
    set({ user: null, token: null });
  },

  loadUser: () => {
    if (typeof window === "undefined") return;
    const token = localStorage.getItem("zuzu_token");
    const userStr = localStorage.getItem("zuzu_user");
    if (token && userStr) {
      try {
        const user = JSON.parse(userStr) as User;
        set({ user, token, isLoading: false });
      } catch {
        localStorage.removeItem("zuzu_token");
        localStorage.removeItem("zuzu_user");
        set({ isLoading: false });
      }
    } else {
      set({ isLoading: false });
    }
  },
}));
