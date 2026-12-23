import { BrowserRouter, Navigate, Route, Routes } from "react-router-dom";

import Login from "./pages/login";
import Dashboard from "./pages/Dashboard";
import ProtectedRoute from "./components/ProtectedRoute";
import ModulePage from "./pages/ModulePage";

function App() {
    return (
        <BrowserRouter>
            <Routes>
                {/* Public route */}
                <Route path="/login" element={<Login />} />

                {/* Authenticated routes */}
                <Route element={<ProtectedRoute />}>
                    <Route path="/dashboard" element={<Dashboard />} />

                    <Route
                        path="/products"
                        element={
                            <ModulePage
                                title="Products"
                                description="Manage your product catalogue, pricing, stock and product images."
                            />
                        }
                    />

                    <Route
                        path="/customers"
                        element={
                            <ModulePage
                                title="Customers"
                                description="Manage customer profiles, contact information and account status."
                            />
                        }
                    />

                    <Route
                        path="/orders"
                        element={
                            <ModulePage
                                title="Orders"
                                description="Manage customer orders, order items, payments and order status."
                            />
                        }
                    />
                </Route>

                {/* Admin-only routes */}
                <Route element={<ProtectedRoute allowedRoles={["admin"]} />}>
                    <Route
                        path="/admin/users"
                        element={
                            <div className="p-8">
                                <h1 className="text-2xl font-bold">
                                    User Management
                                </h1>
                                <p className="mt-2 text-sm text-muted">
                                    Admin user management module will be
                                    implemented here.
                                </p>
                            </div>
                        }
                    />
                </Route>

                {/* Default redirects */}
                <Route
                    path="/"
                    element={<Navigate to="/dashboard" replace />}
                />

                <Route
                    path="*"
                    element={<Navigate to="/dashboard" replace />}
                />
            </Routes>
        </BrowserRouter>
    );
}

export default App;
