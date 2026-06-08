import Link from "next/link";
import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { demoCalls } from "@/lib/content";

export default function CallHistoryPage() {
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Call History</h1>
      <div className="mt-4 grid gap-3 md:grid-cols-4">{["Date range", "New leads", "Appointments", "Language"].map((filter) => <select key={filter} className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"><option>{filter}</option></select>)}</div>
      <Card className="mt-6 overflow-x-auto p-0"><table className="w-full min-w-[900px] text-left text-sm"><thead className="bg-slate-50 text-slate-500"><tr><th className="p-4">Caller</th><th>Intent</th><th>Status</th><th>Duration</th><th>Lead score</th><th>Summary</th><th></th></tr></thead><tbody>{demoCalls.map((call) => <tr key={call.id} className="border-t"><td className="p-4"><div className="font-medium">{call.name}</div><div className="text-slate-500">{call.caller}</div></td><td>{call.intent}</td><td>{call.status}</td><td>{call.duration}</td><td>{call.score}</td><td className="max-w-md pr-4">{call.summary}</td><td><Link className="font-semibold text-blue-600" href={`/call-history/${call.id}`}>Open</Link></td></tr>)}</tbody></table></Card>
    </AppShell>
  );
}
