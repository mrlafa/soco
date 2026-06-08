import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";

export default function AdminPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Admin Panel</h1>
      <div className="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">{["Users", "Businesses", "Call logs", "Subscriptions", "Failed calls", "Plans", "Impersonation", "System health"].map((item) => <Card key={item}><h2 className="font-bold">{item}</h2><p className="mt-2 text-sm text-slate-500">Internal controls and audit-ready operational visibility.</p></Card>)}</div>
    </AppShell>
  );
}
