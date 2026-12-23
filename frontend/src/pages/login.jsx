import { useState } from "react";
import { useNavigate } from "react-router-dom";
import {
    Package,
    Eye,
    EyeOff,
    ArrowRight,
    ShieldCheck,
    LoaderCircle,
} from "lucide-react";
import { useAuth } from "../context/AuthContext";

export default function Login() {
    const { login } = useAuth();
    const navigate = useNavigate();
    const [formData, setFormData] = useState({
        email: "",
        password: "",
    });

    const [showPassword, setShowPassword] = useState(false);
    const [error, setError] = useState("");
    const [submitting, setSubmitting] = useState(false);

    const handleChange = (event) => {
        const { name, value } = event.target;

        setFormData((previous) => ({
            ...previous,
            [name]: value,
        }));
    };

    const handleSubmit = async (event) => {
        event.preventDefault();
        setError("");

        if (!formData.email.trim() || !formData.password) {
            setError("Please enter your email and password.");
            return;
        }

        setSubmitting(true);

        try {
            await login({
                email: formData.email.trim(),
                password: formData.password,
            });

            navigate("/dashboard", { replace: true });
        } catch (err) {
            const responseMessage = err.response?.data?.message;

            setError(responseMessage || "Unable to sign in. Please try again.");
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="flex min-h-screen bg-white">
            {/* Login section */}
            <div className="flex w-full flex-col lg:w-1/2">
                <header className="flex items-center gap-3 px-6 py-7 sm:px-12 lg:px-16">
                    <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white">
                        <Package size={21} />
                    </div>

                    <div>
                        <h1 className="text-lg font-bold tracking-tight">
                            Nexa Business
                        </h1>
                        <p className="text-xs text-muted">
                            Business Management Platform
                        </p>
                    </div>
                </header>

                <main className="flex flex-1 items-center justify-center px-6 py-12 sm:px-12 lg:px-16">
                    <div className="w-full max-w-md">
                        <div className="mb-9">
                            <div className="mb-5 inline-flex rounded-xl bg-brand-50 p-3 text-brand-600">
                                <ShieldCheck size={23} />
                            </div>

                            <h2 className="text-3xl font-bold tracking-tight text-heading">
                                Welcome back
                            </h2>

                            <p className="mt-3 text-sm leading-6 text-muted">
                                Sign in to your account to manage your business
                                operations.
                            </p>
                        </div>

                        <form onSubmit={handleSubmit} className="space-y-5">
                            <div>
                                <label
                                    htmlFor="email"
                                    className="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Email address
                                </label>

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    autoComplete="username"
                                    placeholder="you@company.com"
                                    value={formData.email}
                                    onChange={handleChange}
                                    required
                                    className="w-full rounded-xl border border-border bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-50"
                                />
                            </div>

                            <div>
                                <div className="mb-2 flex items-center justify-between">
                                    <label
                                        htmlFor="password"
                                        className="text-sm font-semibold text-slate-700"
                                    >
                                        Password
                                    </label>
                                </div>

                                <div className="relative">
                                    <input
                                        id="password"
                                        name="password"
                                        type={
                                            showPassword ? "text" : "password"
                                        }
                                        autoComplete="current-password"
                                        placeholder="Enter your password"
                                        value={formData.password}
                                        onChange={handleChange}
                                        required
                                        className="w-full rounded-xl border border-border bg-white px-4 py-3.5 pr-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-50"
                                    />

                                    <button
                                        type="button"
                                        onClick={() =>
                                            setShowPassword((value) => !value)
                                        }
                                        aria-label={
                                            showPassword
                                                ? "Hide password"
                                                : "Show password"
                                        }
                                        className="absolute right-4 top-1/2 -translate-y-1/2 text-muted hover:text-heading"
                                    >
                                        {showPassword ? (
                                            <EyeOff size={19} />
                                        ) : (
                                            <Eye size={19} />
                                        )}
                                    </button>
                                </div>
                            </div>

                            {error && (
                                <div
                                    role="alert"
                                    className="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
                                >
                                    {error}
                                </div>
                            )}

                            <button
                                type="submit"
                                disabled={submitting}
                                className="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {submitting ? (
                                    <>
                                        <LoaderCircle
                                            size={18}
                                            className="animate-spin"
                                        />
                                        Signing in...
                                    </>
                                ) : (
                                    <>
                                        Sign in to your account
                                        <ArrowRight size={18} />
                                    </>
                                )}
                            </button>
                        </form>

                        <p className="mt-8 text-center text-xs leading-5 text-muted">
                            Protected access. Your business data is secured by
                            Nexa Business authentication.
                        </p>
                    </div>
                </main>

                <footer className="px-6 py-6 text-center text-xs text-muted sm:px-12 lg:px-16">
                    © 2026 Nexa Business. All rights reserved.
                </footer>
            </div>

            {/* Branding section */}
            <aside className="relative hidden overflow-hidden bg-[#171B35] lg:flex lg:w-1/2 lg:flex-col lg:justify-between lg:p-16">
                <div className="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl" />
                <div className="absolute -bottom-40 -left-20 h-96 w-96 rounded-full bg-violet-500/20 blur-3xl" />

                <div className="relative z-10">
                    <span className="rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-medium tracking-wide text-indigo-200">
                        BUSINESS MANAGEMENT PLATFORM
                    </span>
                </div>

                <div className="relative z-10 max-w-lg">
                    <div className="mb-8 flex h-16 w-16 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-white shadow-2xl backdrop-blur">
                        <Package size={31} />
                    </div>

                    <h2 className="text-4xl font-bold leading-tight tracking-tight text-white xl:text-5xl">
                        Everything your business needs.
                        <span className="mt-2 block text-indigo-300">
                            All in one place.
                        </span>
                    </h2>

                    <p className="mt-6 max-w-md text-base leading-8 text-slate-300">
                        Manage products, customers, orders and business
                        operations through one streamlined workspace.
                    </p>

                    <div className="mt-10 flex flex-wrap gap-3">
                        {[
                            "Product Management",
                            "Customer Management",
                            "Order Tracking",
                        ].map((item) => (
                            <span
                                key={item}
                                className="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-xs text-slate-200"
                            >
                                {item}
                            </span>
                        ))}
                    </div>
                </div>

                <div className="relative z-10 border-t border-white/10 pt-6 text-xs text-slate-400">
                    A smarter way to manage your business.
                </div>
            </aside>
        </div>
    );
}
