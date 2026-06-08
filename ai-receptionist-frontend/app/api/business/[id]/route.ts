import { NextRequest } from "next/server";
import { proxy } from "@/lib/api-proxy";
export const GET = (request: NextRequest, { params }: { params: { id: string } }) => proxy(request, `/business/${params.id}`);
