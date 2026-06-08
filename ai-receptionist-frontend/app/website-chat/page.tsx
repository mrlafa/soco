import { AppShell } from "@/components/app-shell";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

export default function WebsiteChatPage() {
  const snippet = '<script async src="https://app.example.com/widget.js" data-ai-receptionist="demo-key"></script>';
  return (
    <AppShell>
      <h1 className="text-3xl font-bold">Website Chat Agent</h1>
      <div className="mt-6 grid gap-6 xl:grid-cols-[1fr_0.7fr]">
        <Card><h2 className="font-bold">Embed snippet</h2><textarea readOnly value={snippet} className="mt-4 h-28 w-full rounded-lg border border-slate-200 p-3 font-mono text-sm" /><div className="mt-4 grid gap-4 md:grid-cols-2"><label className="text-sm font-medium">Brand color<input type="color" defaultValue="#2563eb" className="mt-1 h-10 w-full rounded-lg border" /></label><label className="text-sm font-medium">AI greeting<input defaultValue="Hi, how can we help today?" className="mt-1 w-full rounded-lg border px-3 py-2" /></label></div><Button className="mt-5">Save widget</Button></Card>
        <Card><h2 className="font-bold">Preview</h2><div className="mt-5 rounded-xl border bg-slate-50 p-4"><div className="ml-auto w-72 rounded-xl bg-white p-4 shadow-soft"><p className="text-sm">Hi, how can we help today?</p><input className="mt-3 w-full rounded-lg border px-3 py-2 text-sm" placeholder="Type a message" /></div><div className="mt-5 grid h-14 w-14 place-items-center rounded-full bg-blue-600 text-white shadow-lg">AI</div></div></Card>
      </div>
    </AppShell>
  );
}
