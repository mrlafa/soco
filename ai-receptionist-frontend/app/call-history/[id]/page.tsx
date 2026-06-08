import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { demoCalls } from "@/lib/content";

export default function CallDetailPage({ params }: { params: { id: string } }) {
  const call = demoCalls.find((item) => item.id === Number(params.id)) ?? demoCalls[0];
  return (
    <AppShell>
      <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><h1 className="text-3xl font-bold">{call.name}</h1><p className="text-slate-500">{call.caller}</p></div><Button variant="secondary">Export</Button></div>
      <div className="mt-6 grid gap-6 xl:grid-cols-[1fr_0.7fr]"><Card><h2 className="font-bold">Full transcript</h2><p className="mt-4 whitespace-pre-line text-sm text-slate-600">AI: Thanks for calling. How can I help today?{"\n"}Caller: I need an appointment and want to know pricing.{"\n"}AI: I can help with that. What day works best?</p></Card><Card><h2 className="font-bold">AI summary</h2><p className="mt-3 text-sm text-slate-600">{call.summary}</p><dl className="mt-5 space-y-3 text-sm"><div><dt className="text-slate-500">Sentiment</dt><dd>{call.sentiment}</dd></div><div><dt className="text-slate-500">Action items</dt><dd>Send follow-up message and confirm appointment window.</dd></div><div><dt className="text-slate-500">Suggested follow-up</dt><dd>Thanks for calling. We can help with your request and have availability this week.</dd></div></dl></Card></div>
    </AppShell>
  );
}
