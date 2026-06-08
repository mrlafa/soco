import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { telephonyProducts } from "@/lib/content";

export default function CloudTelephonyPage() {
  return (
    <AppShell>
      <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
          <h1 className="text-3xl font-bold">Cloud Telephony Platform</h1>
          <p className="mt-2 max-w-3xl text-slate-600">AakashTel-inspired business communication suite: IVR, bulk voice, SMS, WhatsApp, extensions, smart dialer, click-to-call, call notes, tagging, and analytics.</p>
        </div>
        <Button>Create workspace</Button>
      </div>
      <div className="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        {telephonyProducts.map((product) => (
          <Card key={product.key}>
            <h2 className="text-xl font-bold">{product.name}</h2>
            <p className="mt-2 text-sm text-slate-600">{product.description}</p>
            <div className="mt-4 flex flex-wrap gap-2">
              {product.features.map((feature) => <span key={feature} className="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700">{feature}</span>)}
            </div>
          </Card>
        ))}
      </div>
      <div className="mt-6 grid gap-4 lg:grid-cols-4">
        {["Company-wide", "Customer support", "IT & Operations", "Sales", "Education", "Financial services", "Professional services", "Software & Tech"].map((solution) => <Card key={solution} className="p-4"><div className="font-semibold">{solution}</div><p className="mt-1 text-sm text-slate-500">Solution workflow templates and routing presets.</p></Card>)}
      </div>
    </AppShell>
  );
}
