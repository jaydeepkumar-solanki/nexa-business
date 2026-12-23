import { Package } from "lucide-react";

export default function ModulePage({ title, description }) {
    return (
        <div className="rounded-2xl border border-border bg-white p-8 shadow-sm">
            <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <Package size={23} />
            </div>

            <h1 className="mt-5 text-2xl font-bold tracking-tight">{title}</h1>

            <p className="mt-2 max-w-xl text-sm leading-6 text-muted">
                {description}
            </p>

            <div className="mt-6 rounded-xl border border-dashed border-border bg-slate-50 p-5">
                <p className="text-sm font-medium text-slate-700">
                    Module development in progress
                </p>

                <p className="mt-1 text-xs text-muted">
                    This section will be connected to the Laravel REST APIs.
                </p>
            </div>
        </div>
    );
}
