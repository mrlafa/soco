import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { plans } from "@/lib/content";

export default function BillingPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Billing</h1>
      <p className="mt-2 text-slate-500">Free 1-month trial, usage limits, invoices, and subscription controls.</p>
      <div className="mt-6 grid gap-4 lg:grid-cols-4">{plans.map((plan) => <Card key={plan.name}><h2 className="text-xl font-bold">{plan.name}</h2><p className="mt-2 text-3xl font-black">{plan.price}</p><p className="text-sm text-slate-500">{plan.minutes}</p><ul className="mt-4 space-y-2 text-sm">{plan.features.map((feature) => <li key={feature}>{feature}</li>)}</ul><Button className="mt-5 w-full">Select plan</Button></Card>)}</div>
      <Card className="mt-6"><h2 className="font-bold">Payment method and invoices</h2><p className="mt-2 text-sm text-slate-600">Stripe Customer Portal is used for payment methods, invoices, upgrade, downgrade, and cancellation.</p><Button variant="secondary" className="mt-4">Open billing portal</Button></Card>
    </AppShell>
  );
}
