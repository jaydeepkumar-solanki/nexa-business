import { useAuth } from "../context/AuthContext";
import { useState } from "react";
import {
    LayoutDashboard,
    Package,
    Users,
    ShoppingCart,
    ShieldCheck,
    Search,
    Bell,
    ChevronDown,
    Menu,
    X,
    Plus,
    ArrowUpRight,
    TrendingUp,
    Clock3,
    CheckCircle2,
    MoreHorizontal,
} from "lucide-react";
import { useLocation, useNavigate } from "react-router-dom";
import { LogOut } from "lucide-react";

const navigation = [
    { label: "Dashboard", icon: LayoutDashboard, path: "/dashboard" },
    { label: "Products", icon: Package, path: "/products" },
    { label: "Customers", icon: Users, path: "/customers" },
    { label: "Orders", icon: ShoppingCart, path: "/orders" },
    {
        label: "User Management",
        icon: ShieldCheck,
        path: "/admin/users",
        adminOnly: true,
    },
];

const stats = [
    {
        title: "Total Revenue",
        value: "$24,580.00",
        change: "+12.8%",
        description: "Compared to last month",
        icon: TrendingUp,
    },
    {
        title: "Total Orders",
        value: "1,284",
        change: "+8.2%",
        description: "Compared to last month",
        icon: ShoppingCart,
    },
    {
        title: "Total Customers",
        value: "856",
        change: "+5.4%",
        description: "Compared to last month",
        icon: Users,
    },
    {
        title: "Total Products",
        value: "248",
        change: "+3.1%",
        description: "Compared to last month",
        icon: Package,
    },
];

const orders = [
    {
        id: "#NB-20261201",
        customer: "Olivia Martin",
        email: "olivia@example.com",
        amount: "$420.00",
        status: "Completed",
        date: "Dec 23, 2026",
    },
    {
        id: "#NB-20261202",
        customer: "James Wilson",
        email: "james@example.com",
        amount: "$185.50",
        status: "Processing",
        date: "Dec 22, 2026",
    },
    {
        id: "#NB-20261203",
        customer: "Sophia Taylor",
        email: "sophia@example.com",
        amount: "$680.00",
        status: "Pending",
        date: "Dec 22, 2026",
    },
    {
        id: "#NB-20261204",
        customer: "Noah Anderson",
        email: "noah@example.com",
        amount: "$95.00",
        status: "Completed",
        date: "Dec 21, 2026",
    },
];
function Dashboard() {
    const { user, logout } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();

    const [sidebarOpen, setSidebarOpen] = useState(false);

    const activePage =
        navigation.find((item) => item.path === location.pathname)?.label ??
        "Dashboard";

    const handleLogout = async () => {
        try {
            await logout();
        } finally {
            navigate("/login", { replace: true });
        }
    };

    return (
        <div className="min-h-screen bg-app text-heading">
            {sidebarOpen && (
                <button
                    aria-label="Close navigation overlay"
                    onClick={() => setSidebarOpen(false)}
                    className="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"
                />
            )}

            {/* Sidebar */}
            <aside
                className={`fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-border bg-white transition-transform duration-300 lg:translate-x-0 ${
                    sidebarOpen ? "translate-x-0" : "-translate-x-full"
                }`}
            >
                <div className="flex h-20 items-center justify-between border-b border-border px-6">
                    <div className="flex items-center gap-3">
                        <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white">
                            <Package size={21} strokeWidth={2.3} />
                        </div>
                        <div>
                            <h1 className="text-lg font-bold tracking-tight">
                                Nexa Business
                            </h1>
                            <p className="text-xs text-muted">
                                Business Management
                            </p>
                        </div>
                    </div>

                    <button
                        onClick={() => setSidebarOpen(false)}
                        className="rounded-lg p-2 text-muted hover:bg-slate-100 lg:hidden"
                        aria-label="Close sidebar"
                    >
                        <X size={20} />
                    </button>
                </div>

                <div className="px-4 pt-7">
                    <p className="mb-3 px-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">
                        Workspace
                    </p>

                    <nav className="space-y-1">
                        {navigation
                            .filter(
                                (item) =>
                                    !item.adminOnly || user?.role === "admin",
                            )
                            .map(({ label, icon: Icon, path }) => (
                                <button
                                    key={label}
                                    onClick={() => {
                                        navigate(path);
                                        setSidebarOpen(false);
                                    }}
                                    className={`flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition ${
                                        activePage === label
                                            ? "bg-brand-50 text-brand-700"
                                            : "text-slate-600 hover:bg-slate-50 hover:text-heading"
                                    }`}
                                >
                                    <Icon size={19} strokeWidth={1.9} />
                                    {label}

                                    {activePage === label && (
                                        <span className="ml-auto h-5 w-1 rounded-full bg-brand-600" />
                                    )}
                                </button>
                            ))}
                    </nav>
                </div>

                <div className="mt-auto border-t border-border p-4">
                    <div className="rounded-xl bg-slate-50 p-4">
                        <p className="text-sm font-semibold">Nexa Business</p>
                        <p className="mt-1 text-xs leading-5 text-muted">
                            Manage your business operations in one place.
                        </p>
                    </div>
                </div>
            </aside>

            {/* Main content */}
            <div className="min-h-screen lg:pl-64">
                {/* Topbar */}
                <header className="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-border bg-white/95 px-4 backdrop-blur sm:px-8">
                    <div className="flex items-center gap-3">
                        <button
                            onClick={() => setSidebarOpen(true)}
                            className="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                            aria-label="Open navigation"
                        >
                            <Menu size={22} />
                        </button>

                        <div>
                            <h2 className="text-lg font-semibold tracking-tight">
                                {activePage}
                            </h2>
                            <p className="hidden text-xs text-muted sm:block">
                                Dashboard / {activePage}
                            </p>
                        </div>
                    </div>

                    <div className="flex items-center gap-3 sm:gap-5">
                        <div className="hidden items-center gap-2 rounded-xl border border-border bg-slate-50 px-3 py-2 md:flex">
                            <Search size={16} className="text-muted" />
                            <input
                                type="search"
                                placeholder="Search anything..."
                                className="w-36 bg-transparent text-sm outline-none placeholder:text-slate-400 lg:w-48"
                            />
                            <span className="rounded border border-border bg-white px-1.5 py-0.5 text-[10px] text-muted">
                                /
                            </span>
                        </div>

                        <button
                            aria-label="Notifications"
                            className="relative rounded-xl p-2.5 text-slate-500 hover:bg-slate-100"
                        >
                            <Bell size={20} />
                            <span className="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-rose-500" />
                        </button>

                        <div className="hidden h-8 w-px bg-border sm:block" />

                        <button className="flex items-center gap-2 rounded-xl p-1.5 hover:bg-slate-50">
                            <div className="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700">
                                AD
                            </div>
                            <div className="hidden text-left sm:block">
                                <p className="text-sm font-semibold">
                                    {user?.name}
                                </p>
                                <p className="text-xs text-muted">
                                    {user?.role === "admin"
                                        ? "Administrator"
                                        : "Staff"}
                                </p>
                            </div>
                            <ChevronDown
                                size={16}
                                className="hidden text-muted sm:block"
                            />
                        </button>

                        {/* Logout Button */}
                        <button
                            onClick={handleLogout}
                            className="flex items-center gap-2 rounded-xl border border-border px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                        >
                            <LogOut size={17} />
                            <span className="hidden sm:inline">Logout</span>
                        </button>
                    </div>
                </header>

                {/* Dashboard */}
                <main className="mx-auto max-w-[1600px] p-4 sm:p-8">
                    <div className="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <p className="mb-1 text-sm text-muted">
                                Tuesday, December 23, 2026
                            </p>
                            <h1 className="text-2xl font-bold tracking-tight sm:text-3xl">
                                Welcome back, Admin
                            </h1>
                            <p className="mt-2 text-sm text-muted">
                                Here's what's happening with your business
                                today.
                            </p>
                        </div>

                        <button className="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                            <Plus size={18} />
                            Create new
                        </button>
                    </div>

                    {/* Statistics */}
                    <section className="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        {stats.map((stat) => {
                            const Icon = stat.icon;

                            return (
                                <div
                                    key={stat.title}
                                    className="rounded-2xl border border-border bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                                >
                                    <div className="flex items-center justify-between">
                                        <p className="text-sm font-medium text-muted">
                                            {stat.title}
                                        </p>
                                        <div className="rounded-xl bg-brand-50 p-2.5 text-brand-600">
                                            <Icon size={19} />
                                        </div>
                                    </div>

                                    <h3 className="mt-5 text-2xl font-bold tracking-tight">
                                        {stat.value}
                                    </h3>

                                    <div className="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                        <span className="flex items-center gap-1 font-semibold text-emerald-600">
                                            <ArrowUpRight size={14} />
                                            {stat.change}
                                        </span>
                                        <span className="text-muted">
                                            {stat.description}
                                        </span>
                                    </div>
                                </div>
                            );
                        })}
                    </section>

                    {/* Orders */}
                    <section className="mt-8 overflow-hidden rounded-2xl border border-border bg-white shadow-sm">
                        <div className="flex flex-col justify-between gap-4 border-b border-border p-5 sm:flex-row sm:items-center sm:px-6">
                            <div>
                                <h2 className="text-base font-semibold">
                                    Recent Orders
                                </h2>
                                <p className="mt-1 text-sm text-muted">
                                    An overview of your latest transactions.
                                </p>
                            </div>

                            <button className="inline-flex items-center gap-2 self-start rounded-xl border border-border px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                View all orders
                                <ArrowUpRight size={16} />
                            </button>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full min-w-[720px] text-left">
                                <thead className="bg-slate-50/80">
                                    <tr className="text-xs font-semibold uppercase tracking-wider text-muted">
                                        <th className="px-6 py-4">Order ID</th>
                                        <th className="px-6 py-4">Customer</th>
                                        <th className="px-6 py-4">Amount</th>
                                        <th className="px-6 py-4">Status</th>
                                        <th className="px-6 py-4">Date</th>
                                        <th className="px-6 py-4" />
                                    </tr>
                                </thead>

                                <tbody className="divide-y divide-border">
                                    {orders.map((order) => (
                                        <tr
                                            key={order.id}
                                            className="transition hover:bg-slate-50/70"
                                        >
                                            <td className="px-6 py-4 text-sm font-semibold text-brand-700">
                                                {order.id}
                                            </td>

                                            <td className="px-6 py-4">
                                                <p className="text-sm font-semibold">
                                                    {order.customer}
                                                </p>
                                                <p className="mt-1 text-xs text-muted">
                                                    {order.email}
                                                </p>
                                            </td>

                                            <td className="px-6 py-4 text-sm font-semibold">
                                                {order.amount}
                                            </td>

                                            <td className="px-6 py-4">
                                                <span
                                                    className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ${
                                                        order.status ===
                                                        "Completed"
                                                            ? "bg-emerald-50 text-emerald-700"
                                                            : order.status ===
                                                                "Processing"
                                                              ? "bg-blue-50 text-blue-700"
                                                              : "bg-amber-50 text-amber-700"
                                                    }`}
                                                >
                                                    {order.status ===
                                                        "Completed" && (
                                                        <CheckCircle2
                                                            size={13}
                                                        />
                                                    )}
                                                    {order.status ===
                                                        "Processing" && (
                                                        <Clock3 size={13} />
                                                    )}
                                                    {order.status ===
                                                        "Pending" && (
                                                        <Clock3 size={13} />
                                                    )}
                                                    {order.status}
                                                </span>
                                            </td>

                                            <td className="px-6 py-4 text-sm text-muted">
                                                {order.date}
                                            </td>

                                            <td className="px-6 py-4 text-right">
                                                <button
                                                    aria-label={`More actions for ${order.id}`}
                                                    className="rounded-lg p-2 text-muted hover:bg-slate-100"
                                                >
                                                    <MoreHorizontal size={18} />
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        <div className="border-t border-border px-6 py-4">
                            <p className="text-xs text-muted">
                                Showing 4 sample orders. Live API integration
                                comes next.
                            </p>
                        </div>
                    </section>

                    <footer className="py-8 text-center text-xs text-muted">
                        © 2026 Nexa Business. All rights reserved.
                    </footer>
                </main>
            </div>
        </div>
    );
}

export default Dashboard;
