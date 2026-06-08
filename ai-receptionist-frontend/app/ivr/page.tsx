import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function IvrPage() {
  const options = ["1 Sales team", "2 Support queue", "3 Billing voicemail", "9 Repeat menu"];
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">IVR Builder</h1>
      <div className="mt-6 grid gap-6 xl:grid-cols-[1fr_0.75fr]">
        <Card>
          <h2 className="font-bold">Voice menu</h2>
          <div className="mt-4 grid gap-4">
            <label className="text-sm font-medium">Welcome prompt<textarea className="mt-1 h-24 w-full rounded-lg border px-3 py-2" defaultValue="Thank you for calling. Press 1 for sales, 2 for support, or 3 to leave a voicemail." /></label>
            {options.map((option) => <label key={option} className="text-sm font-medium">Menu option<input className="mt-1 w-full rounded-lg border px-3 py-2" defaultValue={option} /></label>)}
          </div>
          <Button className="mt-5">Save IVR</Button>
        </Card>
        <Card>
          <h2 className="font-bold">Extensions</h2>
          <div className="mt-4 space-y-3">
            {["101 Sales", "102 Support", "103 Operations"].map((extension) => <div key={extension} className="rounded-lg border p-3"><div className="font-semibold">{extension}</div><div className="text-sm text-slate-500">Forwarding, voicemail, 3-way calling enabled</div></div>)}
          </div>
        </Card>
      </div>
    </AppShell>
  );
}
