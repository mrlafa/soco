import Link from "next/link";
import { Button } from "@/components/ui/button";
import { Card } from "@/components/ui/card";

export function AuthCard({ mode }: { mode: "signup" | "login" | "forgot" | "verify" }) {
  const title = { signup: "Create your account", login: "Welcome back", forgot: "Reset your password", verify: "Verify your email" }[mode];
  return (
    <main className="grid min-h-screen place-items-center bg-slate-950 p-4">
      <Card className="w-full max-w-md">
        <h1 className="text-2xl font-bold">{title}</h1>
        <p className="mt-2 text-sm text-slate-500">Start your free AI Receptionist trial and answer every call.</p>
        <form className="mt-6 space-y-4">
          {mode !== "verify" && <label className="block text-sm font-medium">Email<input type="email" className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" /></label>}
          {(mode === "signup" || mode === "login") && <label className="block text-sm font-medium">Password<input type="password" className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" /></label>}
          {mode === "signup" && <label className="block text-sm font-medium">Business name<input className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" /></label>}
          {mode === "verify" && <div className="rounded-lg bg-blue-50 p-4 text-sm text-blue-900">Check your inbox for a secure verification link.</div>}
          <Button className="w-full">{mode === "login" ? "Log in" : mode === "forgot" ? "Send reset link" : mode === "verify" ? "Resend email" : "Start free trial"}</Button>
        </form>
        <div className="mt-4 text-center text-sm text-slate-500">
          {mode === "login" ? <Link href="/forgot-password">Forgot password?</Link> : <Link href="/login">Already have an account?</Link>}
        </div>
      </Card>
    </main>
  );
}
