import { Medicine } from "@/lib/mockData";

interface InventoryTableProps {
  data: Medicine[];
}

export default function InventoryTable({ data }: InventoryTableProps) {
  const getStatusColor = (status: Medicine["status"]) => {
    switch (status) {
      case "In Stock":
        return "bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400";
      case "Low Stock":
        return "bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400";
      case "Out of Stock":
        return "bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400";
      default:
        return "bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400";
    }
  };

  return (
    <div className="overflow-x-auto w-full">
      <table className="w-full text-left border-collapse">
        <thead>
          <tr className="border-b border-zinc-200 dark:border-zinc-800">
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Item Name</th>
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Category</th>
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Stock Level</th>
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Price</th>
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Status</th>
            <th className="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Expiry Date</th>
          </tr>
        </thead>
        <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
          {data.map((item) => (
            <tr key={item.id} className="hover:bg-zinc-50 dark:hover:bg-zinc-900/50 transition-colors">
              <td className="py-4 px-4">
                <p className="font-medium text-zinc-900 dark:text-zinc-100">{item.name}</p>
                <p className="text-xs text-zinc-500 dark:text-zinc-400">{item.id}</p>
              </td>
              <td className="py-4 px-4 text-zinc-600 dark:text-zinc-300">{item.category}</td>
              <td className="py-4 px-4 text-zinc-600 dark:text-zinc-300">{item.stockLevel}</td>
              <td className="py-4 px-4 text-zinc-600 dark:text-zinc-300">${item.price.toFixed(2)}</td>
              <td className="py-4 px-4">
                <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(item.status)}`}>
                  {item.status}
                </span>
              </td>
              <td className="py-4 px-4 text-zinc-600 dark:text-zinc-300">{item.expirationDate}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
