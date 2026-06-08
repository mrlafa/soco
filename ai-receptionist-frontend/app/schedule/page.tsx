import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function SchedulePage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Appointment Scheduling</h1>
      <div className="mt-6 grid gap-6 lg:grid-cols-2">
        <Card><h2 className="font-bold">Availability</h2><div className="mt-4 grid gap-3">{["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"].map((day) => <div key={day} className="grid grid-cols-[1fr_1fr_1fr] gap-2"><span className="py-2 text-sm font-medium">{day}</span><input defaultValue="09:00" className="rounded-lg border px-3 py-2" /><input defaultValue="17:00" className="rounded-lg border px-3 py-2" /></div>)}</div><Button className="mt-5">Save availability</Button></Card>
        <Card><h2 className="font-bold">Booking rules</h2><div className="mt-4 space-y-4"><label className="block text-sm font-medium">Appointment duration<input defaultValue="30" className="mt-1 w-full rounded-lg border px-3 py-2" /></label><label className="block text-sm font-medium">Buffer time<input defaultValue="10" className="mt-1 w-full rounded-lg border px-3 py-2" /></label><Button variant="secondary">Connect Google Calendar</Button></div></Card>
      </div>
    </AppShell>
  );
}
