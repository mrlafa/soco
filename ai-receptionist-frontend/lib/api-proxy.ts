import { NextRequest, NextResponse } from "next/server";

export async function proxy(request: NextRequest, backendPath: string) {
  const base = process.env.NEXT_PUBLIC_API_URL ?? "http://localhost/api";
  const response = await fetch(`${base}${backendPath}`, {
    method: request.method,
    headers: {
      Accept: "application/json",
      "Content-Type": request.headers.get("content-type") ?? "application/json",
      Cookie: request.headers.get("cookie") ?? ""
    },
    body: request.method === "GET" ? undefined : await request.text(),
    cache: "no-store"
  });

  const text = await response.text();
  return new NextResponse(text, {
    status: response.status,
    headers: { "Content-Type": response.headers.get("content-type") ?? "application/json" }
  });
}
