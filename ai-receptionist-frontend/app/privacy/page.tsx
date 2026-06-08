import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function PrivacyPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Privacy & Data Settings</h1>
      <Card className="mt-6 space-y-4">
        <label className="flex items-center justify-between rounded-lg border p-4 text-sm font-medium">Call recording<input type="checkbox" className="rounded" /></label>
        <label className="block text-sm font-medium">Data retention days<input defaultValue="365" className="mt-1 w-full rounded-lg border px-3 py-2" /></label>
        <Button variant="secondary">Export my data</Button>
        <Button className="bg-red-600 hover:bg-red-700">Delete account and call data</Button>
      </Card>
    </AppShell>
  );
}
