import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";

export default function CallAnalyticsPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Call Reporting and Analytics</h1>
      <div className="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">{["Total calls", "Answered calls", "Transfers", "Tagged calls"].map((metric, index) => <Card key={metric}><p className="text-sm text-slate-500">{metric}</p><p className="mt-2 text-3xl font-black">{[12480, 10332, 2140, 588][index].toLocaleString()}</p></Card>)}</div>
      <div className="mt-6 grid gap-6 xl:grid-cols-2"><Card><h2 className="font-bold">Top tags</h2><div className="mt-4 space-y-3">{["Sales inquiry", "Support", "Urgent", "Spam"].map((tag) => <div key={tag} className="flex justify-between rounded-lg bg-slate-50 p-3"><span>{tag}</span><span className="font-semibold">{Math.floor(Math.random() * 400 + 100)}</span></div>)}</div></Card><Card><h2 className="font-bold">Campaign performance</h2><div className="mt-4 space-y-3">{["Answered", "Failed", "Opted out", "Callback requested"].map((row) => <div key={row} className="flex justify-between rounded-lg bg-slate-50 p-3"><span>{row}</span><span className="font-semibold">{Math.floor(Math.random() * 50 + 10)}%</span></div>)}</div></Card></div>
    </AppShell>
  );
}
