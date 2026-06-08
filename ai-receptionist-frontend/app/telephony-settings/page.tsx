import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function TelephonySettingsPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Telephony Settings</h1>
      <div className="mt-6 grid gap-6 xl:grid-cols-2">
        <Card><h2 className="font-bold">Numbers and routing</h2><div className="mt-4 grid gap-4"><input className="rounded-lg border px-3 py-2" placeholder="Business phone number" /><select className="rounded-lg border px-3 py-2"><option>IVR</option><option>SMS</option><option>WhatsApp</option><option>SIP trunk</option></select><textarea className="rounded-lg border px-3 py-2" placeholder="Routing config JSON" /></div><Button className="mt-5">Save routing</Button></Card>
        <Card><h2 className="font-bold">Notifications and templates</h2><div className="mt-4 grid gap-4"><select className="rounded-lg border px-3 py-2"><option>Missed call</option><option>Voicemail</option><option>Campaign completed</option><option>Urgent call</option></select><input className="rounded-lg border px-3 py-2" placeholder="Destination email, SMS, or webhook" /><textarea className="rounded-lg border px-3 py-2" placeholder="Personalized message template" /></div><Button className="mt-5">Save rule</Button></Card>
      </div>
    </AppShell>
  );
}
