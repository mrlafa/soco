import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function CampaignsPage() {
  return (
    <AppShell>
      <div className="flex justify-between gap-4"><div><h1 className="text-3xl font-bold">Campaigns</h1><p className="text-slate-500">Voice broadcasting, smart dialer, bulk SMS, and WhatsApp outreach.</p></div><Button>New campaign</Button></div>
      <div className="mt-6 grid gap-4 lg:grid-cols-4">{["Voice Broadcasting", "Smart Dialer", "Bulk SMS", "WhatsApp"].map((type) => <Card key={type}><h2 className="font-bold">{type}</h2><p className="mt-2 text-sm text-slate-600">Create personalized messages, import contacts, schedule delivery, and track results.</p></Card>)}</div>
      <Card className="mt-6 overflow-x-auto p-0"><table className="w-full min-w-[800px] text-left text-sm"><thead className="bg-slate-50"><tr><th className="p-4">Campaign</th><th>Type</th><th>Status</th><th>Contacts</th><th>Concurrent calls</th></tr></thead><tbody>{["Admission reminders", "Payment follow-up", "Service outage alert"].map((name, index) => <tr key={name} className="border-t"><td className="p-4 font-medium">{name}</td><td>{index === 0 ? "voice_broadcast" : index === 1 ? "smart_dialer" : "bulk_sms"}</td><td>draft</td><td>{(index + 1) * 1200}</td><td>{(index + 1) * 20}</td></tr>)}</tbody></table></Card>
    </AppShell>
  );
}
