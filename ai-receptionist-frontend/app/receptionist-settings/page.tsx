import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

const fields = ["Receptionist name", "Voice", "Language", "Greeting", "Business tone", "Call script", "FAQs", "Services", "Escalation rules", "Call transfer number", "SMS notification number", "Email summary recipients", "Data retention preference"];

export default function SettingsPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">AI Receptionist Settings</h1>
      <Card className="mt-6">
        <div className="grid gap-4 md:grid-cols-2">
          {fields.map((field) => <label key={field} className="text-sm font-medium text-slate-700">{field}<input className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" placeholder={field} /></label>)}
          <label className="flex items-center gap-3 rounded-lg border border-slate-200 p-4 text-sm font-medium"><input type="checkbox" className="rounded" /> Call recording enabled</label>
        </div>
        <Button className="mt-6">Save settings</Button>
      </Card>
    </AppShell>
  );
}
