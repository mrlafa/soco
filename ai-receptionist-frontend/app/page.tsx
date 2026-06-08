"use client";

import Link from "next/link";
import { motion } from "framer-motion";
import { Bot, CalendarCheck, CheckCircle2, Clock, Headphones, Lock, MessageSquare, PhoneForwarded, ShieldCheck, Sparkles } from "lucide-react";
import { plans } from "@/lib/content";
import { Button } from "@/components/ui/button";
import { Card } from "@/components/ui/card";
import type { ElementType } from "react";

const features: Array<[string, ElementType]> = [
  ["Deliver great first impressions automatically", Headphones],
  ["Works when you can't", Clock],
  ["Fully customizable voice and more", Bot],
  ["Available 24/7", CheckCircle2],
  ["Privacy-first hosting", Lock],
  ["Call history and summary after every call", MessageSquare]
];

const faqs = ["Can I use my existing number?", "How does call forwarding work?", "Can I customize the AI voice?", "Can it schedule appointments?", "Is call data private?", "Does it support multiple languages?", "Can I cancel anytime?"];

export default function LandingPage() {
  return (
    <main className="bg-white">
      <section className="overflow-hidden px-6 py-20 sm:py-28">
        <div className="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }}>
            <div className="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-700"><Sparkles className="h-4 w-4" /> Live in under 5 minutes</div>
            <h1 className="mt-6 text-5xl font-black tracking-tight text-slate-950 sm:text-7xl">AI Receptionist</h1>
            <p className="mt-6 max-w-2xl text-xl text-slate-600">Never miss a business call again — even after hours.</p>
            <div className="mt-6 flex flex-wrap gap-2 text-sm font-semibold text-slate-700">
              {["Live in under 5 minutes", "Works with your existing number", "Sounds natural and professional"].map((badge) => <span key={badge} className="rounded-full border border-slate-200 px-3 py-1">{badge}</span>)}
            </div>
            <div className="mt-8 flex flex-col gap-3 sm:flex-row">
              <Link href="/signup"><Button className="h-12 px-6">Try Free for 1 Month</Button></Link>
              <Link href="#demo"><Button variant="secondary" className="h-12 px-6">Hear AI Receptionist in Action</Button></Link>
            </div>
            <p className="mt-4 text-sm text-slate-500">See how every call gets answered — every time.</p>
          </motion.div>
          <Card className="relative border-blue-100 bg-gradient-to-br from-slate-950 to-blue-950 p-6 text-white">
            <div className="rounded-xl bg-white/10 p-5">
              <div className="flex items-center gap-3"><PhoneForwarded className="h-5 w-5 text-cyan-300" /><span className="text-sm text-cyan-100">Live call</span></div>
              <p className="mt-5 text-2xl font-semibold">“Thanks for calling Bright Dental. I can help schedule your appointment. What day works best?”</p>
            </div>
            <div className="mt-4 grid gap-3 sm:grid-cols-3">
              {["Intent detected", "Lead captured", "Summary sent"].map((item) => <div key={item} className="rounded-lg bg-white/10 p-3 text-sm">{item}</div>)}
            </div>
          </Card>
        </div>
      </section>

      <section id="demo" className="bg-slate-50 px-6 py-16">
        <div className="mx-auto max-w-5xl text-center">
          <h2 className="text-3xl font-bold">Hear the AI Receptionist in action</h2>
          <p className="mt-3 text-slate-600">One call is all it takes. Experience firsthand how naturally and professionally your AI assistant handles every call.</p>
          <Button className="mt-6">Call Now for Free</Button>
        </div>
      </section>

      <section className="px-6 py-16">
        <div className="mx-auto grid max-w-7xl gap-4 md:grid-cols-3">
          {features.map(([label, Icon]) => <Card key={label as string}><Icon className="h-6 w-6 text-blue-600" /><h3 className="mt-4 font-bold">{label as string}</h3></Card>)}
        </div>
      </section>

      <section className="bg-slate-950 px-6 py-16 text-white">
        <div className="mx-auto grid max-w-5xl gap-6 md:grid-cols-3">
          {["Set up call forwarding", "Personalize your AI staff", "Never miss another lead"].map((step, index) => <div key={step}><div className="text-4xl font-black text-cyan-300">{index + 1}</div><h3 className="mt-2 text-xl font-bold">{step}</h3></div>)}
        </div>
      </section>

      <section className="px-6 py-16">
        <div className="mx-auto max-w-7xl">
          <div className="text-center"><p className="font-semibold text-blue-600">Limited-time offer: Try any plan free for 1 month</p><h2 className="mt-2 text-3xl font-bold">Plans that scale with every call</h2></div>
          <div className="mt-8 grid gap-4 lg:grid-cols-4">{plans.map((plan) => <Card key={plan.name}><h3 className="text-xl font-bold">{plan.name}</h3><p className="mt-2 text-3xl font-black">{plan.price}<span className="text-sm font-medium text-slate-500">/mo</span></p><p className="mt-2 text-sm text-slate-500">{plan.minutes} · {plan.sms}</p><ul className="mt-4 space-y-2 text-sm">{["Phone number included", "Call history and email summaries", "Customizable receptionists", "Robust data privacy", "Website integration chat agent", "Call forwarding", "Text notifications", "Multi-language support", "Outbound calls", "Appointment scheduling"].map((f) => <li key={f} className="flex gap-2"><CheckCircle2 className="h-4 w-4 text-blue-600" />{f}</li>)}</ul></Card>)}</div>
        </div>
      </section>

      <section className="bg-slate-50 px-6 py-16"><div className="mx-auto max-w-4xl"><h2 className="text-3xl font-bold">FAQ</h2><div className="mt-6 divide-y rounded-xl border bg-white">{faqs.map((faq) => <div key={faq} className="p-5"><h3 className="font-semibold">{faq}</h3><p className="mt-2 text-sm text-slate-600">Yes. AI Receptionist is designed for existing numbers, simple forwarding, and flexible customization.</p></div>)}</div></div></section>
      <section className="px-6 py-20 text-center"><ShieldCheck className="mx-auto h-10 w-10 text-blue-600" /><h2 className="mt-4 text-4xl font-black">Start your free AI Receptionist trial today.</h2><Link href="/signup"><Button className="mt-6 h-12 px-7">Try Free for 1 Month</Button></Link></section>
    </main>
  );
}
