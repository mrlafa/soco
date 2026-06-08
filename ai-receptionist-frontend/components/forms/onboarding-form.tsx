"use client";

import { useState } from "react";
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { z } from "zod";
import { businessSchema } from "@/lib/schemas";
import { Button } from "@/components/ui/button";
import { Card } from "@/components/ui/card";

type BusinessInput = z.infer<typeof businessSchema>;

const steps = ["Business", "Receptionist", "Rules", "Knowledge", "Phone", "Billing"];

export function OnboardingForm() {
  const [step, setStep] = useState(0);
  const form = useForm<BusinessInput>({
    resolver: zodResolver(businessSchema),
    defaultValues: { name: "", industry: "", website: "", email: "", phone_number: "", timezone: "America/New_York" }
  });

  return (
    <Card className="mx-auto max-w-4xl">
      <div className="grid gap-2 sm:grid-cols-6">
        {steps.map((label, index) => (
          <button key={label} onClick={() => setStep(index)} className={`rounded-lg px-3 py-2 text-xs font-semibold ${index === step ? "bg-blue-600 text-white" : "bg-slate-100 text-slate-600"}`}>{label}</button>
        ))}
      </div>
      <form className="mt-8 space-y-5" onSubmit={form.handleSubmit(() => setStep(Math.min(step + 1, steps.length - 1)))}>
        {step === 0 && (
          <div className="grid gap-4 md:grid-cols-2">
            {(["name", "industry", "website", "email", "phone_number", "timezone"] as const).map((field) => (
              <label key={field} className="text-sm font-medium capitalize text-slate-700">
                {field.replace("_", " ")}
                <input {...form.register(field)} className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" />
                {form.formState.errors[field] && <span className="text-xs text-red-600">{form.formState.errors[field]?.message}</span>}
              </label>
            ))}
          </div>
        )}
        {step === 1 && <SetupPanel title="Receptionist Setup" items={["AI receptionist name", "Voice selection", "Language", "Greeting message", "Tone style"]} />}
        {step === 2 && <SetupPanel title="Call Handling Rules" items={["Business hours", "After-hours behavior", "Emergency keywords", "Transfer rules", "SMS notifications"]} />}
        {step === 3 && <SetupPanel title="Knowledge Base" items={["FAQs", "Services", "Pricing information", "Location", "Policies", "Custom instructions"]} />}
        {step === 4 && <SetupPanel title="Phone Setup" items={["Assign Twilio phone number", "Show call forwarding instructions", "Place a test call"]} />}
        {step === 5 && <SetupPanel title="Billing" items={["Select plan", "Start 1-month free trial", "Continue to Stripe checkout"]} />}
        <div className="flex justify-between">
          <Button type="button" variant="secondary" onClick={() => setStep(Math.max(step - 1, 0))}>Back</Button>
          <Button type="submit">{step === steps.length - 1 ? "Start trial" : "Continue"}</Button>
        </div>
      </form>
    </Card>
  );
}

function SetupPanel({ title, items }: { title: string; items: string[] }) {
  return (
    <div>
      <h2 className="text-xl font-bold">{title}</h2>
      <div className="mt-4 grid gap-3 md:grid-cols-2">
        {items.map((item) => (
          <label key={item} className="text-sm font-medium text-slate-700">
            {item}
            <input className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2" placeholder={item} />
          </label>
        ))}
      </div>
    </div>
  );
}
