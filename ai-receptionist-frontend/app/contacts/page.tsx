import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function ContactsPage() {
  return (
    <AppShell>
      <div className="flex justify-between"><h1 className="text-3xl font-bold">Customer Details</h1><Button>Import contacts</Button></div>
      <Card className="mt-6 overflow-x-auto p-0"><table className="w-full min-w-[760px] text-left text-sm"><thead className="bg-slate-50"><tr><th className="p-4">Name</th><th>Phone</th><th>Company</th><th>Tags</th><th>Last note</th></tr></thead><tbody>{["Aarav Sharma", "Maya Gurung", "Nisha KC"].map((name) => <tr key={name} className="border-t"><td className="p-4 font-medium">{name}</td><td>+977 98XXXXXXX</td><td>Demo Business</td><td>Lead, Follow-up</td><td>Asked for pricing and callback tomorrow.</td></tr>)}</tbody></table></Card>
    </AppShell>
  );
}
