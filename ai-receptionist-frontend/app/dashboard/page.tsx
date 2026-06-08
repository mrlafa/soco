import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { StatCard } from "@/components/dashboard/stat-card";
import { demoCalls, stats } from "@/lib/content";

export default function DashboardPage() {
  return (
    <AppShell>
      <div className="mb-6"><h1 className="text-3xl font-bold">Dashboard</h1><p className="text-slate-500">Your 24/7 phone, chat, scheduling, and follow-up command center.</p></div>
      <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">{stats.map((stat) => <StatCard key={stat.label} {...stat} />)}</div>
      <div className="mt-6 grid gap-6 xl:grid-cols-[1.4fr_0.8fr]">
        <Card><h2 className="font-bold">Recent call summaries</h2><div className="mt-4 space-y-4">{demoCalls.map((call) => <div key={call.id} className="rounded-lg border border-slate-100 p-4"><div className="flex items-center justify-between"><span className="font-semibold">{call.name}</span><span className="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{call.intent}</span></div><p className="mt-2 text-sm text-slate-600">{call.summary}</p></div>)}</div></Card>
        <Card><h2 className="font-bold">Quick setup checklist</h2><div className="mt-4 space-y-3 text-sm">{["Business profile complete", "Receptionist greeting customized", "Twilio number assigned", "Call forwarding tested", "Stripe trial active"].map((item, index) => <div key={item} className="flex items-center gap-3"><span className={`h-3 w-3 rounded-full ${index < 3 ? "bg-emerald-500" : "bg-slate-300"}`} />{item}</div>)}</div><div className="mt-6 rounded-lg bg-cyan-50 p-4 text-sm text-cyan-900">AI receptionist status: Online. Phone number status: Ready. Current plan: Growth trial.</div></Card>
      </div>
    </AppShell>
  );
}
