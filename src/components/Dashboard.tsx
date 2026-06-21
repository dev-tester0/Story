"use client";

import { useState } from "react";
import { Package, DollarSign, AlertTriangle, AlertCircle, Search, Plus } from "lucide-react";
import StatCard from "./StatCard";
import InventoryTable from "./InventoryTable";
import { mockInventory } from "@/lib/mockData";

export default function Dashboard() {
  const [searchTerm, setSearchTerm] = useState("");

  const filteredInventory = mockInventory.filter((item) =>
    item.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    item.id.toLowerCase().includes(searchTerm.toLowerCase()) ||
    item.category.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const totalItems = mockInventory.length;
  const totalValue = mockInventory.reduce((acc, item) => acc + (item.price * item.stockLevel), 0);
  const lowStockItems = mockInventory.filter(item => item.status === "Low Stock").length;
  const outOfStockItems = mockInventory.filter(item => item.status === "Out of Stock").length;

  return (
    <div className="flex flex-col gap-8 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div>
        <h1 className="text-3xl font-bold text-zinc-900 dark:text-zinc-50 tracking-tight">Pharmacy Dashboard</h1>
        <p className="mt-2 text-zinc-600 dark:text-zinc-400">Manage your inventory, monitor stock levels, and track alerts.</p>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <StatCard
          title="Total Items"
          value={totalItems}
          icon={<Package className="w-5 h-5" />}
          description="Unique medicines in stock"
        />
        <StatCard
          title="Total Value"
          value={`$${totalValue.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`}
          icon={<DollarSign className="w-5 h-5" />}
          description="Estimated inventory value"
        />
        <StatCard
          title="Low Stock Alerts"
          value={lowStockItems}
          icon={<AlertTriangle className="w-5 h-5" />}
          description="Items needing reorder soon"
        />
        <StatCard
          title="Out of Stock"
          value={outOfStockItems}
          icon={<AlertCircle className="w-5 h-5" />}
          description="Items currently unavailable"
        />
      </div>

      {/* Main Inventory Section */}
      <div className="bg-white dark:bg-zinc-900 rounded-xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div className="p-6 border-b border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <h2 className="text-xl font-semibold text-zinc-900 dark:text-zinc-50">Inventory List</h2>

          <div className="flex flex-col sm:flex-row gap-4">
            <div className="relative">
              <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <Search className="h-4 w-4 text-zinc-400" />
              </div>
              <input
                type="text"
                placeholder="Search inventory..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="block w-full pl-10 pr-3 py-2 border border-zinc-300 dark:border-zinc-700 rounded-lg bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent sm:text-sm"
              />
            </div>
            <button className="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
              <Plus className="h-4 w-4 mr-2" />
              Add Medicine
            </button>
          </div>
        </div>

        <InventoryTable data={filteredInventory} />

        {filteredInventory.length === 0 && (
          <div className="p-8 text-center text-zinc-500 dark:text-zinc-400">
            No items found matching your search.
          </div>
        )}
      </div>
    </div>
  );
}
